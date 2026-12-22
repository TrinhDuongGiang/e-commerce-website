<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    private const SELLER_COMMISSION_RATE = 0.10;

    public function index()
    {
        $adminId = auth()->id();

        // Only orders belonging to this Admin's store.
        $storeOrders = Order::where('admin_id', $adminId);

        $totalOrders = (clone $storeOrders)
            ->where('status', '!=', 'cancelled')
            ->count();

        $totalUsers = User::where('role', 'client')->count();

        $totalProducts = Product::where('admin_id', $adminId)
            ->whereNull('seller_id')
            ->count();

        $refundedOrders = (clone $storeOrders)
            ->where('status', 'refunded');

        $totalRefunds = (clone $refundedOrders)->count();

        $totalRefundAmount = (float) (clone $refundedOrders)
            ->sum('total_price');

        // Only delivered orders are included in financial calculations.
        $deliveredOrders = (clone $storeOrders)
            ->where('status', 'delivered')
            ->get();

        $financials = $this->calculateFinancials($deliveredOrders);

        $totalRevenue = $financials['revenue'];
        $totalCost = $financials['cost'];
        $totalCommission = $financials['commission'];
        $totalProfit = $financials['profit'];
        $totalPaymentFee = $financials['payment_fee'];

        // Coupon feature has not been implemented yet.
        $totalCouponDiscount = 0;

        // Default: 5D view.
        $analytics = $this->fetchAnalyticsData($adminId, '5D');

        // Top 5 best-selling products from delivered orders.
        $productSales = [];

        foreach ($deliveredOrders as $order) {
            $items = $this->getOrderItems($order);

            foreach ($items as $item) {
                $name = $item['name'] ?? 'Unknown';
                $qty = (int) ($item['qty'] ?? 0);

                if (!isset($productSales[$name])) {
                    $productSales[$name] = 0;
                }

                $productSales[$name] += $qty;
            }
        }

        arsort($productSales);

        $top5 = array_slice($productSales, 0, 5, true);

        $productLabels = array_keys($top5);
        $productCounts = array_values($top5);

        $days = $analytics['labels'];
        $revenueData = $analytics['data'];

        return view('admin.dashboard', compact(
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
        $adminId = auth()->id();

        return response()->json(
            $this->fetchAnalyticsData($adminId, $range)
        );
    }

    /**
     * Calculate Admin dashboard financial metrics.
     *
     * Admin revenue:
     *   Revenue from Admin-owned products.
     *
     * Seller commission:
     *   10% of Seller product revenue.
     *
     * Admin profit:
     *   Admin revenue - Admin product cost
     *   - Admin allocated payment fee + Seller commission.
     */
    private function calculateFinancials($orders): array
    {
        $productIds = $orders
            ->flatMap(function ($order) {
                return collect($this->getOrderItems($order))
                    ->pluck('id');
            })
            ->filter()
            ->unique()
            ->values();

        $productsById = $productIds->isNotEmpty()
            ? Product::whereIn('id', $productIds)
                ->get(['id', 'cost_price'])
                ->keyBy('id')
            : collect();

        $adminRevenue = 0;
        $adminCost = 0;
        $sellerRevenue = 0;
        $adminPaymentFee = 0;

        // Cache Stripe fees by PaymentIntent to avoid duplicate API calls.
        $paymentFeesByIntent = [];

        foreach ($orders as $order) {
            $items = $this->getOrderItems($order);

            $orderAdminRevenue = 0;
            $orderSellerRevenue = 0;
            $orderAdminCost = 0;

            foreach ($items as $item) {
                $qty = (int) ($item['qty'] ?? 0);
                $price = (float) ($item['price'] ?? 0);

                if ($qty <= 0) {
                    continue;
                }

                // Item price is already the product's final selling price.
                $lineRevenue = $price * $qty;

                $productId = $item['id'] ?? null;
                $product = $productId
                    ? $productsById->get($productId)
                    : null;

                $costPrice = (float) ($item['cost_price']
                    ?? $product?->cost_price
                    ?? 0);

                $lineCost = $costPrice * $qty;

                if (empty($item['seller_id'])) {
                    // Admin-owned product.
                    $orderAdminRevenue += $lineRevenue;
                    $orderAdminCost += $lineCost;
                } else {
                    // Seller-owned product.
                    $orderSellerRevenue += $lineRevenue;
                }
            }

            $adminRevenue += $orderAdminRevenue;
            $sellerRevenue += $orderSellerRevenue;
            $adminCost += $orderAdminCost;

            // Allocate the actual Stripe fee to Admin products
            // according to their share of this order's item revenue.
            $orderItemRevenue = $orderAdminRevenue + $orderSellerRevenue;

            if (
                $orderItemRevenue > 0
                && $orderAdminRevenue > 0
                && $order->payment_method === 'stripe'
                && !empty($order->payment_intent_id)
                && !empty($order->stripe_amount_cents)
            ) {
                $paymentIntentId = $order->payment_intent_id;

                if (!array_key_exists($paymentIntentId, $paymentFeesByIntent)) {
                    $paymentFeesByIntent[$paymentIntentId] =
                        $this->getStripePaymentFeeRate($paymentIntentId);
                }

                $feeRate = $paymentFeesByIntent[$paymentIntentId];

                $orderPaymentFee = (float) $order->total_price * $feeRate;

                $adminPaymentFee += $orderPaymentFee
                    * ($orderAdminRevenue / $orderItemRevenue);
            }
        }

        $commission = $sellerRevenue * self::SELLER_COMMISSION_RATE;

        $revenue = $adminRevenue + $commission;

        $profit = $adminRevenue
            - $adminCost
            - $adminPaymentFee
            + $commission;

        return [
            'revenue' => $revenue,
            'cost' => $adminCost,
            'commission' => $commission,
            'profit' => $profit,
            'payment_fee' => $adminPaymentFee,
        ];
    }

    /**
     * Retrieve the actual Stripe fee ratio for a PaymentIntent.
     *
     * Returns:
     * Actual Stripe fee / PaymentIntent amount.
     *
     * The ratio can then be applied to an order's site-currency amount.
     * Returns 0 when Stripe has not made the fee information available.
     */
    private function getStripePaymentFeeRate(string $paymentIntentId): float
    {
        if (empty(env('STRIPE_SECRET'))) {
            return 0;
        }

        try {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

            $paymentIntent = \Stripe\PaymentIntent::retrieve(
                $paymentIntentId,
                [
                    'expand' => ['latest_charge.balance_transaction'],
                ]
            );

            $amount = (int) ($paymentIntent->amount ?? 0);

            $charge = $paymentIntent->latest_charge ?? null;

            $balanceTransaction = $charge
                ? ($charge->balance_transaction ?? null)
                : null;

            if (
                !$balanceTransaction
                || !is_object($balanceTransaction)
                || $amount <= 0
            ) {
                return 0;
            }

            $fee = (int) ($balanceTransaction->fee ?? 0);

            return $fee / $amount;

        } catch (\Exception $e) {
            \Log::warning(
                "Unable to retrieve Stripe fee for PaymentIntent {$paymentIntentId}: "
                . $e->getMessage()
            );

            return 0;
        }
    }

    /**
     * Normalize items_json into an array.
     */
    private function getOrderItems(Order $order): array
    {
        $items = $order->items_json;

        if (is_string($items)) {
            $items = json_decode($items, true);
        }

        return is_array($items) ? $items : [];
    }

    /**
     * Revenue chart uses:
     * Admin product revenue + Seller commission.
     *
     * Only delivered orders belonging to this Admin are included.
     */
    private function calculateChartRevenue($orders): float
    {
        $adminRevenue = 0;
        $sellerRevenue = 0;

        foreach ($orders as $order) {
            foreach ($this->getOrderItems($order) as $item) {
                $qty = (int) ($item['qty'] ?? 0);
                $price = (float) ($item['price'] ?? 0);

                if ($qty <= 0) {
                    continue;
                }

                $lineRevenue = $price * $qty;

                if (empty($item['seller_id'])) {
                    $adminRevenue += $lineRevenue;
                } else {
                    $sellerRevenue += $lineRevenue;
                }
            }
        }

        return $adminRevenue
            + ($sellerRevenue * self::SELLER_COMMISSION_RATE);
    }

    private function fetchAnalyticsData($adminId, $range)
    {
        $labels = [];
        $data = [];

        if ($range === '1D') {
            for ($i = 23; $i >= 0; $i--) {
                $time = Carbon::now()->subHours($i);

                $labels[] = $time->format('H:00');

                $orders = Order::where('admin_id', $adminId)
                    ->where('status', 'delivered')
                    ->whereBetween('created_at', [
                        $time->copy()->startOfHour(),
                        $time->copy()->endOfHour(),
                    ])
                    ->get();

                $data[] = $this->calculateChartRevenue($orders);
            }
        } elseif ($range === '5D' || $range === '1M') {
            $count = $range === '5D' ? 5 : 30;

            for ($i = $count - 1; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);

                $labels[] = $date->format('D j M');

                $orders = Order::where('admin_id', $adminId)
                    ->where('status', 'delivered')
                    ->whereDate('created_at', $date->toDateString())
                    ->get();

                $data[] = $this->calculateChartRevenue($orders);
            }
        } elseif ($range === '1Y') {
            for ($i = 11; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);

                $labels[] = $date->format('M Y');

                $orders = Order::where('admin_id', $adminId)
                    ->where('status', 'delivered')
                    ->whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->get();

                $data[] = $this->calculateChartRevenue($orders);
            }
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
}
