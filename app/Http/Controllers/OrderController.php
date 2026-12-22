<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

use App\Models\Order;
use App\Models\Product;
use App\Mail\OrderStatusMail;
use App\Models\OrderReturn;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $adminId = auth()->user()->role === 'admin' ? auth()->id() : auth()->user()->admin_id;
        $query = Order::with(['user', 'deliveryBoy', 'delivery'])->where('admin_id', $adminId);

        if (auth()->check() && auth()->user()->role === 'seller') {
            $sellerId = auth()->id();
            // Additionally filter by seller items inside the order if needed, 
            // but for now admin_id scopes it to the store.
            $query->whereJsonContains('items_json', ['seller_id' => (int) $sellerId]);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get Seller information for products in the current orders
        $sellerIds = $orders->getCollection()
            ->flatMap(function ($order) {
                return collect($order->items_json ?? [])
                    ->pluck('seller_id');
            })
            ->filter()
            ->unique()
            ->values();

        $sellersById = $sellerIds->isNotEmpty()
            ? \App\Models\User::whereIn('id', $sellerIds)
                ->get(['id', 'name', 'email'])
                ->keyBy('id')
            : collect();

        $deliveryBoys = \App\Models\User::where('role', 'delivery_boy')
            ->whereHas('applications', function ($q) {
                $q->where('store_owner_id', Auth::id())
                    ->where('status', 'approved');
            })->get(['id', 'name']);

        // If a seller has no delivery boys of their own, let them assign their admin's delivery boys
        if (auth()->check() && auth()->user()->role === 'seller' && $deliveryBoys->isEmpty()) {
            $deliveryBoys = \App\Models\User::where('role', 'delivery_boy')
                ->whereHas('applications', function ($q) {
                    $q->where('store_owner_id', auth()->user()->admin_id)
                        ->where('status', 'approved');
                })->get(['id', 'name']);
        }

        // Pre-build JSON for the details modal (avoids Blade parse issues with closures)
        $ordersJson = $orders->map(function ($order) use ($sellersById) {
            return [
                'id' => $order->id,
                'customer_name' => $order->user->name,
                'customer_email' => $order->user->email,
                'items' => $order->items_json,
                'sellers' => collect($order->items_json ?? [])
                    ->pluck('seller_id')
                    ->filter()
                    ->unique()
                    ->map(function ($sellerId) use ($sellersById) {
                        $seller = $sellersById->get($sellerId);

                        return $seller ? [
                            'name' => $seller->name,
                            'email' => $seller->email,
                        ] : null;
                    })
                    ->filter()
                    ->values()
                    ->all(),
                'total_price' => $order->total_price,
                'total_items' => $order->total_items,
                'status' => $order->status,
                'pickup_image' => $order->delivery?->pickup_image ? asset($order->delivery->pickup_image) : null,
                'delivery_image' => $order->delivery?->delivery_image ? asset($order->delivery->delivery_image) : null,
                'secret_code' => $order->delivery?->secret_code,
                'delivery_boy_id' => $order->delivery_boy_id,
                'delivery_boy_name' => $order->deliveryBoy?->name ?? 'Not Assigned',
                'assignment_type' => $order->assignment_type,
                'date' => $order->created_at->format('M d, Y h:i A'),
            ];
        });

        $viewPrefix = auth()->check() && auth()->user()->role === 'seller' ? 'seller' : 'admin';
        return view("$viewPrefix.orders", compact('orders', 'ordersJson', 'deliveryBoys'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::with('user')->findOrFail($id);

        $adminId = auth()->user()->role === 'admin' ? auth()->id() : auth()->user()->admin_id;
        if ($order->admin_id != $adminId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|string|in:completed,shipped,delivered,cancelled,processing'
        ]);

        $oldStatus = $order->status;
        $order->status = $request->status;

        // If status changed to delivered, process delivery partner payment
        if ($oldStatus !== 'delivered' && $request->status === 'delivered') {
            $order->processDeliveryPayment();
        }

        $order->save();

        // If status changed to cancelled, restore stock
        if ($oldStatus !== 'cancelled' && $request->status === 'cancelled') {
            if (is_array($order->items_json)) {
                foreach ($order->items_json as $item) {
                    $this->restoreOrderItemStock($item);
                }
            }
        }

        // Send email notification to the customer if the status actually changed
        if ($oldStatus !== $request->status) {
            try {
                Mail::to($order->user->email)->send(new OrderStatusMail($order, $request->status));
            } catch (\Exception $e) {
                // Log the error but don't block the status update
                \Log::error('Failed to send order status email: ' . $e->getMessage());
                return response()->json([
                    'success' => true,
                    'message' => 'Status updated, but email notification failed to send.'
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Order status updated & customer notified via email.']);
    }

    private function restoreOrderItemStock(array $item): void
    {
        $product = null;

        if (isset($item['id'])) {
            $product = Product::find($item['id']);
        }

        if (!$product && isset($item['name'])) {
            $product = Product::where('name', $item['name'])->first();
        }

        if (!$product) {
            return;
        }

        $qty = (int) ($item['qty'] ?? 0);
        if ($qty <= 0) {
            return;
        }

        $product->stock_quantity += $qty;
        $product->save();

        if (!empty($item['color'])) {
            $colorVariant = $product->variants()
                ->where('variant_type', 'color')
                ->where('value', $item['color'])
                ->first();

            if ($colorVariant) {
                $colorVariant->stock_quantity += $qty;
                $colorVariant->save();
            }
        }

        if (!empty($item['size'])) {
            $sizeVariant = $product->variants()
                ->where('variant_type', 'size')
                ->where('value', $item['size'])
                ->first();

            if ($sizeVariant) {
                $sizeVariant->stock_quantity += $qty;
                $sizeVariant->save();
            }
        }
    }

    public function assignPartner(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $adminId = auth()->user()->role === 'admin' ? auth()->id() : auth()->user()->admin_id;
        if ($order->admin_id != $adminId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'delivery_boy_id' => 'required|exists:users,id'
        ]);

        $oldStatus = $order->status;

        $order->update([
            'delivery_boy_id' => $request->delivery_boy_id,
            'status' => 'processing', // Automatically move to processing when assigned
            'assignment_type' => 'admin'
        ]);

        if ($oldStatus !== 'processing') {
            try {
                \Illuminate\Support\Facades\Mail::to($order->user->email)
                    ->send(new \App\Mail\OrderStatusMail($order, 'processing'));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Assign Partner Email Failed: " . $e->getMessage());
            }
        }

        try {
            \Illuminate\Support\Facades\Mail::to($order->deliveryBoy->email)
                ->send(new \App\Mail\WorkAssignedMail($order));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Delivery Boy Assigned Email Failed: " . $e->getMessage());
        }

        return response()->json(['success' => true, 'message' => 'Delivery partner assigned successfully!']);
    }
 
    public function refundOrder(Request $request, $id)
    {
        $user = auth()->user();

        try {
            $result = \Illuminate\Support\Facades\DB::transaction(function () use ($id, $user) {
                $order = Order::whereKey($id)->lockForUpdate()->firstOrFail();
                $items = collect($order->items_json ?? []);

                if ($items->isEmpty()) {
                    return [
                        'success' => false,
                        'message' => 'Order items are missing.',
                        'status' => 422,
                    ];
                }

                // Check order ownership.
                if ($user->role === 'seller') {
                    $ownsOrder = (int) $order->admin_id === (int) $user->admin_id
                        && $items->every(function ($item) use ($user) {
                            return (int) ($item['seller_id'] ?? 0) === (int) $user->id;
                        });
                } elseif ($user->role === 'admin') {
                    $ownsOrder = (int) $order->admin_id === (int) $user->id
                        && $items->every(function ($item) {
                            return empty($item['seller_id']);
                        });
                } else {
                    $ownsOrder = false;
                }

                if (!$ownsOrder) {
                    return [
                        'success' => false,
                        'message' => 'Unauthorized to refund this order.',
                        'status' => 403,
                    ];
                }

                // Prevent duplicate refunds.
                if ($order->status === 'refunded' || $order->stripe_refund_id) {
                    return [
                        'success' => false,
                        'message' => 'This order has already been refunded or has a previous refund request.',
                        'status' => 422,
                    ];
                }

                // Cancelled orders can be refunded immediately.
                // Returning orders require a completed return request.
                if ($order->status === 'returning') {
                    $returnCompleted = OrderReturn::where('order_id', $order->id)
                        ->where('status', 'completed')
                        ->exists();

                    if (!$returnCompleted) {
                        return [
                            'success' => false,
                            'message' => 'The returned product must be received by the store before issuing a refund.',
                            'status' => 422,
                        ];
                    }
                } elseif ($order->status !== 'cancelled') {
                    return [
                        'success' => false,
                        'message' => 'Only cancelled orders or completed return requests can be refunded.',
                        'status' => 422,
                    ];
                }

                $refundAmount = (float) $order->total_price;

                if ($refundAmount <= 0) {
                    return [
                        'success' => false,
                        'message' => 'Invalid refund amount.',
                        'status' => 422,
                    ];
                }

                $customer = \App\Models\User::whereKey($order->user_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Get and lock the Admin/Seller who owns this order.
                $storeOwner = \App\Models\User::whereKey($user->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Add refunded money to Customer balance.
                $customer->increment('balance', $refundAmount);

                // Deduct the same amount from Admin/Seller balance.
                $storeOwner->decrement('balance', $refundAmount);

                $originalStatus = $order->status;

                $order->update([
                    'status' => 'refunded',
                    'refunded_at' => now(),
                ]);

                // Restore stock for returned orders after the refund is completed.
                // Cancelled orders already restored their stock when cancelled.
                if ($originalStatus === 'returning') {
                    foreach ($items as $item) {
                        if (is_array($item)) {
                            $this->restoreOrderItemStock($item);
                        }
                    }
                }

                return [
                    'success' => true,
                    'message' => 'Refund successfully added to the customer wallet.',
                    'status' => 200,
                    'order' => $order,
                ];
            });

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ], $result['status']);
            }

            $order = $result['order'];

            // Mark cancellation notification as read.
            $user->unreadNotifications()
                ->where('type', 'App\Notifications\OrderCancelledNotification')
                ->where('data->order_id', $order->id)
                ->get()
                ->markAsRead();

            try {
                if ($order->user && $order->user->email) {
                    Mail::to($order->user->email)
                        ->send(new OrderStatusMail($order, 'refunded'));
                }
            } catch (\Exception $e) {
                \Log::error(
                    "Refund email failed for order #{$order->id}: " . $e->getMessage()
                );
            }

            return response()->json([
                'success' => true,
                'message' => $result['message'],
            ]);

        } catch (\Exception $e) {
            \Log::error(
                "Wallet refund failed for order #{$id}: " . $e->getMessage()
            );

            return response()->json([
                'success' => false,
                'message' => 'Refund failed. Please try again.',
            ], 500);
        }
    }
}
