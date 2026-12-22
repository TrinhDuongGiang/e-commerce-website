<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SellerDashboardController extends Controller
{
    private const SELLER_COMMISSION_RATE = 0.10;

    public function index()
    {
        $sellerId = auth()->id();

        // Only orders containing products belonging to the current seller.
        $orders = $this->getSellerOrders($sellerId);

        // Order count excludes cancelled orders.
        $totalOrders = $orders
            ->where('status', '!=', 'cancelled')
            ->count();

        $totalUsers = User::where('role', 'client')->count();

        $totalProducts = Product::where('seller_id', $sellerId)->count();

        $totalRefunds = $orders
            ->where('status', 'refunded')
            ->count();

        $totalRefundAmount = 0;
        $productSales = [];

        // Financial metrics are calculated from delivered orders only.
        $deliveredOrders = $orders->where('status', 'delivered');

        $totalRevenue = 0;
        $totalCost = 0;
        $totalCommission = 0;
        $totalPaymentFee = 0;

        // Cache product costs to avoid querying the same product repeatedly.
        $productIds = [];

        foreach ($orders as $order) {
            foreach ($this->getSellerItems($order, $sellerId) as $item) {
                if (!empty($item['id'])) {
                    $productIds[] = $item['id'];
                }
            }
        }

        $productCosts = Product::whereIn('id', array_unique($productIds))
            ->pluck('cost_price', 'id');

        foreach ($orders as $order) {
            $sellerItems = $this->getSellerItems($order, $sellerId);

            if ($order->status === 'refunded') {
                // Count only the seller's product value in a refunded order.
                foreach ($sellerItems as $item) {
                    $qty = (int) ($item['qty'] ?? 0);
                    $price = (float) ($item['price'] ?? 0);

                    $totalRefundAmount += $qty * $price;
                }
            }

            if ($order->status !== 'delivered') {
                continue;
            }

            $sellerRevenue = 0;
            $sellerCost = 0;
            $sellerQuantity = 0;

            foreach ($sellerItems as $item) {
                $qty = (int) ($item['qty'] ?? 0);
                $price = (float) ($item['price'] ?? 0);

                if ($qty <= 0) {
                    continue;
                }

                $lineRevenue = $qty * $price;

                // Prefer the historical cost price stored at checkout.
                // Fall back to the current product cost for older orders.
                if (isset($item['cost_price'])) {
                    $costPrice = (float) $item['cost_price'];
                } else {
                    $productId = $item['id'] ?? null;
                    $costPrice = $productId
                        ? (float) ($productCosts[$productId] ?? 0)
                        : 0;
                }

                $lineCost = $qty * $costPrice;

                $sellerRevenue += $lineRevenue;
                $sellerCost += $lineCost;
                $sellerQuantity += $qty;

                $name = $item['name'] ?? 'Unknown';

                if (!isset($productSales[$name])) {
                    $productSales[$name] = 0;
                }

                $productSales[$name] += $qty;
            }

            $commission = $sellerRevenue * self::SELLER_COMMISSION_RATE;

            $paymentFee = $this->calculateSellerPaymentFee(
                $order,
                $sellerItems,
                $sellerRevenue
            );

            $totalRevenue += $sellerRevenue;
            $totalCost += $sellerCost;
            $totalCommission += $commission;
            $totalPaymentFee += $paymentFee;
        }

        // Seller profit = Revenue - Cost - Commission - Payment Fee.
        $totalProfit = $totalRevenue
            - $totalCost
            - $totalCommission
            - $totalPaymentFee;

        // Coupon functionality has not been implemented yet.
        $totalCouponDiscount = 0;

        // Top 5 products are based on delivered orders only.
        arsort($productSales);

        $top5 = array_slice($productSales, 0, 5, true);

        $productLabels = array_keys($top5);
        $productCounts = array_values($top5);

        // Default analytics range: 5 days.
        $analytics = $this->fetchAnalyticsData($sellerId, '5D');

        $days = $analytics['labels'];
        $revenueData = $analytics['data'];

        return view('seller.dashboard', compact(
            'totalOrders',
            'totalUsers',
            'totalRevenue',
            'totalProducts',
            'totalRefunds',
            'totalRefundAmount',
            'totalCost',
            'totalCommission',
            'totalProfit',
            'totalPaymentFee',
            'totalCouponDiscount',
            'days',
            'revenueData',
            'productLabels',
            'productCounts'
        ));
    }

    public function getAnalytics(Request $request)
    {
        $range = $request->get('range', '5D');

        if (!in_array($range, ['1D', '5D', '1M', '1Y'], true)) {
            $range = '5D';
        }

        $sellerId = auth()->id();

        return response()->json(
            $this->fetchAnalyticsData($sellerId, $range)
        );
    }

    /**
     * Get orders containing products belonging to this seller.
     */
    private function getSellerOrders($sellerId)
    {
        return Order::whereJsonContains(
            'items_json',
            [['seller_id' => (int) $sellerId]]
        )->get();
    }

    /**
     * Decode order items and return only this seller's products.
     */
    private function getSellerItems($order, $sellerId)
    {
        $items = $order->items_json;

        if (is_string($items)) {
            $items = json_decode($items, true);
        }

        if (!is_array($items)) {
            return [];
        }

        return array_values(array_filter($items, function ($item) use ($sellerId) {
            return is_array($item)
                && isset($item['seller_id'])
                && (int) $item['seller_id'] === (int) $sellerId;
        }));
    }

    /**
     * Calculate the actual Stripe fee allocated to this seller.
     *
     * The Stripe fee is allocated in two steps:
     * 1. Allocate the PaymentIntent fee to this Order using
     *    stripe_amount_cents / PaymentIntent amount.
     * 2. Allocate the Order fee to the seller using the seller's
     *    product revenue / total product revenue in that Order.
     *
     * Returns 0 when the actual Stripe fee cannot be retrieved.
     */
    private function calculateSellerPaymentFee($order, $sellerItems, $sellerRevenue)
    {
        if (
            empty($order->payment_intent_id)
            || empty($order->stripe_amount_cents)
            || $sellerRevenue <= 0
        ) {
            return 0;
        }

        $paymentIntentId = $order->payment_intent_id;

        $feeData = $this->getStripePaymentFee($paymentIntentId);

        if (!$feeData || $feeData['amount'] <= 0) {
            return 0;
        }

        $orderAmountCents = (int) $order->stripe_amount_cents;

        if ($orderAmountCents <= 0) {
            return 0;
        }

        // Allocate the PaymentIntent fee to this Order.
        $orderFee = ($feeData['fee'] / 100)
            * ($orderAmountCents / $feeData['amount']);

        // Calculate total product value in this Order.
        $items = $order->items_json;

        if (is_string($items)) {
            $items = json_decode($items, true);
        }

        if (!is_array($items)) {
            return 0;
        }

        $orderProductRevenue = 0;

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $qty = (int) ($item['qty'] ?? 0);
            $price = (float) ($item['price'] ?? 0);

            if ($qty > 0) {
                $orderProductRevenue += $qty * $price;
            }
        }

        if ($orderProductRevenue <= 0) {
            return 0;
        }

        // Allocate only the seller's share of the Order fee.
        return $orderFee * ($sellerRevenue / $orderProductRevenue);
    }

    /**
     * Retrieve the actual Stripe fee from the PaymentIntent's latest charge.
     *
     * Stripe fees are returned in the smallest currency unit (usually cents).
     */
    private function getStripePaymentFee($paymentIntentId)
    {
        static $feeCache = [];

        if (array_key_exists($paymentIntentId, $feeCache)) {
            return $feeCache[$paymentIntentId];
        }

        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

            $paymentIntent = \Stripe\PaymentIntent::retrieve([
                'id' => $paymentIntentId,
                'expand' => ['latest_charge.balance_transaction'],
            ]);

            $charge = $paymentIntent->latest_charge;

            if (is_string($charge)) {
                $charge = \Stripe\Charge::retrieve([
                    'id' => $charge,
                    'expand' => ['balance_transaction'],
                ]);
            }

            if (!$charge || empty($charge->balance_transaction)) {
                $feeCache[$paymentIntentId] = null;
                return null;
            }

            $balanceTransaction = $charge->balance_transaction;

            if (is_string($balanceTransaction)) {
                $balanceTransaction = \Stripe\BalanceTransaction::retrieve(
                    $balanceTransaction
                );
            }

            if (!$balanceTransaction || !isset($balanceTransaction->fee)) {
                $feeCache[$paymentIntentId] = null;
                return null;
            }

            $feeCache[$paymentIntentId] = [
                'fee' => (int) $balanceTransaction->fee,
                'amount' => (int) ($paymentIntent->amount ?? 0),
            ];

            return $feeCache[$paymentIntentId];

        } catch (\Throwable $e) {
            \Log::warning('Unable to retrieve Stripe payment fee for Seller Dashboard', [
                'payment_intent_id' => $paymentIntentId,
                'error' => $e->getMessage(),
            ]);

            $feeCache[$paymentIntentId] = null;

            return null;
        }
    }

    /**
     * Generate revenue analytics using delivered orders only.
     */
    private function fetchAnalyticsData($sellerId, $range)
    {
        $labels = [];
        $data = [];

        $allOrders = $this->getSellerOrders($sellerId)
            ->where('status', 'delivered');

        $calculateRevenue = function ($orders) use ($sellerId) {
            $revenue = 0;

            foreach ($orders as $order) {
                $sellerItems = $this->getSellerItems($order, $sellerId);

                foreach ($sellerItems as $item) {
                    $qty = (int) ($item['qty'] ?? 0);
                    $price = (float) ($item['price'] ?? 0);

                    if ($qty > 0) {
                        $revenue += $qty * $price;
                    }
                }
            }

            return (float) $revenue;
        };

        if ($range === '1D') {
            for ($i = 23; $i >= 0; $i--) {
                $time = Carbon::now()->subHours($i);

                $labels[] = $time->format('H:00');

                $hourOrders = $allOrders->filter(function ($order) use ($time) {
                    return $order->created_at
                        && $order->created_at->between(
                            $time->copy()->startOfHour(),
                            $time->copy()->endOfHour()
                        );
                });

                $data[] = $calculateRevenue($hourOrders);
            }

        } elseif ($range === '5D' || $range === '1M') {
            $count = $range === '5D' ? 5 : 30;

            for ($i = $count - 1; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);

                $labels[] = $date->format('D j M');

                $dateOrders = $allOrders->filter(function ($order) use ($date) {
                    return $order->created_at
                        && $order->created_at->isSameDay($date);
                });

                $data[] = $calculateRevenue($dateOrders);
            }

        } elseif ($range === '1Y') {
            for ($i = 11; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);

                $labels[] = $date->format('M Y');

                $monthOrders = $allOrders->filter(function ($order) use ($date) {
                    return $order->created_at
                        && $order->created_at->month === $date->month
                        && $order->created_at->year === $date->year;
                });

                $data[] = $calculateRevenue($monthOrders);
            }
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
}
