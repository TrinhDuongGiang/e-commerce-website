<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use App\Models\Product;
use App\Models\Order;

class StripeController extends Controller
{
    public function checkout(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Please login to proceed with payment.'], 401);
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $cartItems = $request->input('cart_items');
        $orderPayload = $this->buildOrderPayload($cartItems);

        if (empty($orderPayload['items'])) {
            return response()->json(['error' => 'Cart is empty or invalid.'], 400);
        }

        $totalAmount = $orderPayload['total_amount'];

        $currentCurrency = \App\Models\SiteSetting::where('key', 'site_currency')->value('value') ?? 'USD';
        $stripeAmount = $totalAmount;

        if (strtoupper($currentCurrency) !== 'USD') {
            $apiKey = env('EXCHANGE_RATE_API_KEY');

            if ($apiKey) {
                try {
                    $response = \Illuminate\Support\Facades\Http::get(
                        "https://v6.exchangerate-api.com/v6/{$apiKey}/latest/" . strtoupper($currentCurrency)
                    );

                    if ($response->successful()) {
                        $rates = $response->json()['conversion_rates'];

                        if (isset($rates['USD'])) {
                            $stripeAmount = $totalAmount * $rates['USD'];
                        }
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error(
                        "Failed to fetch exchange rate for Stripe checkout: " . $e->getMessage()
                    );
                }
            }
        }

        try {
            $paymentAmountCents = (int) round($stripeAmount * 100);

            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => $paymentAmountCents,
                'currency' => 'usd',
                'payment_method_types' => ['card'],
            ]);

            // Allocate the exact Stripe amount to each store order.
            // This ensures all order amounts add up to the PaymentIntent amount.
            $orderGroups = array_values($orderPayload['groups']);
            $allocations = [];
            $allocatedCents = 0;

            foreach ($orderGroups as $index => $group) {
                $rawCents = ($totalAmount > 0)
                    ? ($group['total_price'] / $totalAmount) * $paymentAmountCents
                    : 0;

                $baseCents = (int) floor($rawCents);

                $allocations[$index] = [
                    'cents' => $baseCents,
                    'remainder' => $rawCents - $baseCents,
                ];

                $allocatedCents += $baseCents;
            }

            $remainingCents = $paymentAmountCents - $allocatedCents;

            $remainderOrder = array_keys($allocations);

            usort($remainderOrder, function ($a, $b) use ($allocations) {
                return $allocations[$b]['remainder'] <=> $allocations[$a]['remainder'];
            });

            for ($i = 0; $i < $remainingCents; $i++) {
                $allocations[$remainderOrder[$i]]['cents']++;
            }

            foreach ($orderGroups as $index => &$group) {
                $group['stripe_amount_cents'] = $allocations[$index]['cents'];
            }
            unset($group);

            $totalItemsCount = $orderPayload['total_items'];

            session([
                'last_order' => $orderPayload['items'],
                'order_groups' => $orderGroups,
                'last_total' => $totalAmount,
                'last_count' => $totalItemsCount,
                'order_time' => now()->timestamp,
                'payment_intent_id' => $paymentIntent->id,
                'order_admin_id' => count($orderPayload['groups']) > 0
                    ? $orderPayload['groups'][0]['admin_id']
                    : null
            ]);

            // Debug checkout data
            \Illuminate\Support\Facades\Log::info('STRIPE CHECKOUT - ORDER SAVED', [
                'order_data' => $orderPayload['items'],
                'cart_keys' => collect($orderPayload['items'])->pluck('cart_key')->all(),
                'session_id' => session()->getId(),
            ]);

            return response()->json([
                'clientSecret' => $paymentIntent->client_secret,
                'total' => $totalAmount
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function success()
    {
        $orderTime = session('order_time');

        if (!$orderTime || (now()->timestamp - $orderTime > 300)) {
            abort(404);
        }

        $orderData = session('last_order');
        $orderGroups = session('order_groups', []);
        $total = session('last_total');

        // Debug order data received by success()
        \Illuminate\Support\Facades\Log::info('STRIPE SUCCESS - ORDER DATA', [
            'order_data' => $orderData,
            'cart_keys' => collect($orderData ?? [])->pluck('cart_key')->all(),
            'session_id' => session()->getId(),
        ]);

        if ($orderData && auth()->check()) {
            try {
                $paymentIntentId = session('payment_intent_id');

                if ($paymentIntentId && Order::where('payment_intent_id', $paymentIntentId)->exists()) {

                    $purchasedKeys = collect($orderData)
                        ->pluck('cart_key')
                        ->filter()
                        ->values()
                        ->all();

                    session()->put('purchasedCartKeys', $purchasedKeys);

                    \Illuminate\Support\Facades\Log::info('STRIPE SUCCESS - DUPLICATE ORDER', [
                        'purchased_keys' => $purchasedKeys,
                        'session_id' => session()->getId(),
                    ]);

                    session()->forget([
                        'last_order',
                        'last_total',
                        'last_count',
                        'order_time',
                        'payment_intent_id',
                        'order_admin_id',
                        'order_groups'
                    ]);

                    return redirect()->route('payment.success');
                }

                if (empty($orderGroups)) {
                    $orderGroups = [
                        [
                            'admin_id' => session('order_admin_id'),
                            'items' => $orderData,
                            'total_price' => $total,
                            'total_items' => session('last_count', count($orderData)),
                        ]
                    ];
                }

                // Verify payment directly with Stripe before creating orders
                try {
                    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

                    $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentIntentId);

                    $expectedAmountCents = array_sum(array_map(
                        fn ($group) => (int) ($group['stripe_amount_cents'] ?? 0),
                        $orderGroups
                    ));

                    if (
                        $paymentIntent->status !== 'succeeded' ||
                        $paymentIntent->currency !== 'usd' ||
                        $expectedAmountCents <= 0 ||
                        $paymentIntent->amount !== $expectedAmountCents
                    ) {
                        \Illuminate\Support\Facades\Log::warning(
                            'Stripe payment verification failed.',
                            ['payment_intent_id' => $paymentIntentId]
                        );

                        return redirect()->route('cart')
                            ->with('error', 'Payment could not be verified. Please try again.');
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error(
                        'Stripe PaymentIntent verification error: ' . $e->getMessage()
                    );

                    return redirect()->route('cart')
                        ->with('error', 'Unable to verify your payment. Please contact support.');
                }

                \Illuminate\Support\Facades\DB::transaction(function () use (
                    $orderData,
                    $orderGroups,
                    $total,
                    $paymentIntentId
                ) {
                    $this->deductPurchasedStock($orderData);

                    foreach ($orderGroups as $group) {
                        $storeOwnerId = $group['store_owner_id'] ?? null;

                        if (!$storeOwnerId) {
                            throw new \RuntimeException('Store owner ID is missing.');
                        }

                        $storeOwner = \App\Models\User::whereKey($storeOwnerId)
                            ->lockForUpdate()
                            ->first();

                        if (!$storeOwner) {
                            throw new \RuntimeException('Store owner not found.');
                        }

                        Order::create([
                            'admin_id' => $group['admin_id'] ?? session('order_admin_id'),
                            'user_id' => auth()->id(),
                            'payment_intent_id' => $paymentIntentId,
                            'payment_method' => 'stripe',
                            'stripe_amount_cents' => $group['stripe_amount_cents'] ?? null,
                            'total_price' => $group['total_price'] ?? $total,
                            'total_items' => $group['total_items'] ?? session('last_count', count($orderData)),
                            'items_json' => $group['items'] ?? $orderData,
                            'status' => 'completed'
                        ]);

                        $storeOwner->increment('balance', $group['total_price'] ?? $total);
                    }
                });

                // Save purchased cart keys
                $purchasedKeys = collect($orderData)
                    ->pluck('cart_key')
                    ->filter()
                    ->values()
                    ->all();

                session()->put('purchasedCartKeys', $purchasedKeys);

                \Illuminate\Support\Facades\Log::info('STRIPE SUCCESS - FLASH SAVED', [
                    'purchased_keys' => $purchasedKeys,
                    'session_value' => session('purchasedCartKeys'),
                    'session_id' => session()->getId(),
                ]);

                try {
                    \Illuminate\Support\Facades\Mail::to(auth()->user()->email)
                        ->send(new \App\Mail\OrderSuccessMail($orderData, $total));
                } catch (\Exception $mailException) {
                    \Illuminate\Support\Facades\Log::error(
                        'Stripe order email failed: ' . $mailException->getMessage()
                    );
                }

                session()->forget([
                    'last_order',
                    'last_total',
                    'last_count',
                    'order_time',
                    'payment_intent_id',
                    'order_admin_id',
                    'order_groups'
                ]);

            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error(
                    'Stripe success processing failed: ' . $e->getMessage()
                );
            }
        }

        return redirect()->route('payment.success');
    }

    public function cancel()
    {
        return redirect()->route('cart')->with('error', 'Payment was cancelled.');
    }

    private function buildOrderPayload(array $cartItems): array
    {
        $items = [];
        $groups = [];
        $totalAmount = 0;
        $totalItems = 0;

        foreach ($cartItems as $id => $data) {
            $productId = is_array($data) && isset($data['productId'])
                ? (int) $data['productId']
                : (int) $id;

            $product = Product::availableForBuyers()->find($productId);

            if (!$product) {
                continue;
            }

            $quantity = is_array($data)
                ? (int) ($data['qty'] ?? 0)
                : (int) $data;

            if ($quantity <= 0) {
                continue;
            }

            $color = is_array($data) && isset($data['color']) ? $data['color'] : null;
            $size = is_array($data) && isset($data['size']) ? $data['size'] : null;

            if ($color) {
                $colorStock = $product->variants()
                    ->where('variant_type', 'color')
                    ->where('value', $color)
                    ->value('stock_quantity');

                if ($colorStock !== null && $colorStock < $quantity) {
                    return [
                        'items' => [],
                        'groups' => [],
                        'total_amount' => 0,
                        'total_items' => 0,
                    ];
                }
            }

            if ($size) {
                $sizeStock = $product->variants()
                    ->where('variant_type', 'size')
                    ->where('value', $size)
                    ->value('stock_quantity');

                if ($sizeStock !== null && $sizeStock < $quantity) {
                    return [
                        'items' => [],
                        'groups' => [],
                        'total_amount' => 0,
                        'total_items' => 0,
                    ];
                }
            }

            $storeOwnerId = $product->seller_id ?: $product->admin_id;
            $storeAdminId = $product->admin_id;

            if (!$storeOwnerId || !$storeAdminId) {
                continue;
            }

            $storeName = 'E-Shop';

            if ($product->seller_id) {
                $storeName = $product->seller->name ?? 'E-Shop';
            } elseif ($product->admin_id) {
                $adminUser = \App\Models\User::find($product->admin_id);
                $storeName = ($adminUser && $adminUser->role === 'admin')
                    ? 'E-Shop'
                    : ($adminUser->name ?? 'E-Shop');
            }

            $productName = $product->name;

            if ($color || $size) {
                $variants = array_filter([$color, $size]);
                $productName .= ' (' . implode(', ', $variants) . ')';
            }

            $item = [
                'id' => $product->id,
                'cart_key' => (string) $id,
                'name' => $productName,
                'price' => $product->final_price,
                'qty' => $quantity,
                'color' => $color,
                'size' => $size,
                'seller_id' => $product->seller_id,
                'admin_id' => $product->admin_id,
                'store_name' => $storeName,
                'path' => $product->main_image_url,
            ];

            $items[] = $item;
            $totalAmount += $product->final_price * $quantity;
            $totalItems += $quantity;

            if (!isset($groups[$storeOwnerId])) {
                $groups[$storeOwnerId] = [
                    'admin_id' => $storeAdminId,
                    'store_owner_id' => $storeOwnerId,
                    'store_name' => $storeName,
                    'items' => [],
                    'total_price' => 0,
                    'total_items' => 0,
                ];
            }

            $groups[$storeOwnerId]['items'][] = $item;
            $groups[$storeOwnerId]['total_price'] += $product->final_price * $quantity;
            $groups[$storeOwnerId]['total_items'] += $quantity;
        }

        return [
            'items' => $items,
            'groups' => array_values($groups),
            'total_amount' => $totalAmount,
            'total_items' => $totalItems,
        ];
    }

    private function deductPurchasedStock(array $items): void
    {
        foreach ($items as $item) {
            $productId = (int) ($item['id'] ?? 0);
            $quantity = (int) ($item['qty'] ?? 0);

            if ($productId <= 0 || $quantity <= 0) {
                throw new \RuntimeException('Invalid purchased product.');
            }

            $product = Product::whereKey($productId)
                ->lockForUpdate()
                ->first();

            if (
                !$product ||
                $product->stock_quantity === null ||
                $product->stock_quantity < $quantity
            ) {
                throw new \RuntimeException(
                    'Insufficient stock for product: ' . ($item['name'] ?? $productId)
                );
            }

            $colorVariant = null;

            if (!empty($item['color'])) {
                $colorVariant = $product->variants()
                    ->where('variant_type', 'color')
                    ->where('value', $item['color'])
                    ->lockForUpdate()
                    ->first();

                if ($colorVariant && $colorVariant->stock_quantity < $quantity) {
                    throw new \RuntimeException('Insufficient color variant stock.');
                }
            }

            $sizeVariant = null;

            if (!empty($item['size'])) {
                $sizeVariant = $product->variants()
                    ->where('variant_type', 'size')
                    ->where('value', $item['size'])
                    ->lockForUpdate()
                    ->first();

                if ($sizeVariant && $sizeVariant->stock_quantity < $quantity) {
                    throw new \RuntimeException('Insufficient size variant stock.');
                }
            }

            $product->stock_quantity -= $quantity;
            $product->save();

            if ($colorVariant) {
                $colorVariant->stock_quantity -= $quantity;
                $colorVariant->save();
            }

            if ($sizeVariant) {
                $sizeVariant->stock_quantity -= $quantity;
                $sizeVariant->save();
            }
        }
    }
}
