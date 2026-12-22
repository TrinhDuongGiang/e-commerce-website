<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderReturn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ReturnRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $adminId = $user->role === 'admin' ? $user->id : $user->admin_id;

        $query = OrderReturn::with(['order', 'user', 'deliveryBoy'])
            ->whereHas('order', function ($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            });

        // Filter return requests to show only the seller's own products.
        if ($user->role === 'seller') {
            $sellerId = $user->id;

            $query->whereHas('order', function ($q) use ($sellerId) {
                $q->whereJsonContains('items_json', [
                    'seller_id' => (int) $sellerId
                ]);
            });
        }

        // Apply the selected return status filter.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->orderBy('created_at', 'desc')->paginate(15);

        // Retrieve delivery partners approved by the store owner.
        $deliveryBoys = \App\Models\User::where('role', 'delivery_boy')
            ->whereHas('applications', function ($q) use ($user) {
                $q->where('store_owner_id', $user->id)
                    ->where('status', 'approved');
            })
            ->get(['id', 'name']);

        // Use the admin's approved delivery partners if the seller has none.
        if ($user->role === 'seller' && $deliveryBoys->isEmpty()) {
            $deliveryBoys = \App\Models\User::where('role', 'delivery_boy')
                ->whereHas('applications', function ($q) use ($user) {
                    $q->where('store_owner_id', $user->admin_id)
                        ->where('status', 'approved');
                })
                ->get(['id', 'name']);
        }

        // Prepare return request data for the details modal.
        $returnsJson = $returns->map(function ($return) {
            $order = $return->order;
            $customer = $return->user;

            $canRefund = $return->status === 'completed'
                && $order
                && $order->status === 'returning'
                && empty($order->stripe_refund_id);

            return [
                'id' => $return->id,
                'order_id' => $return->order_id,

                'customer_name' => $customer?->name ?? 'N/A',
                'customer_email' => $customer?->email ?? 'N/A',

                'reason' => $return->reason,
                'status' => $return->status,

                // Include order refund information for the Refund button.
                'order_status' => $order?->status,
                'stripe_refund_id' => $order?->stripe_refund_id,
                'refunded_at' => $order?->refunded_at,
                'can_refund' => (bool) $canRefund,

                'items' => $order?->items_json ?? [],
                'total_price' => $order?->total_price ?? 0,

                'date' => $return->created_at
                    ? $return->created_at->format('M d, Y h:i A')
                    : 'N/A',

                'delivery_boy_id' => $return->delivery_boy_id,
                'delivery_boy_name' => $return->deliveryBoy?->name ?? 'Not Assigned',

                'pickup_image' => $return->pickup_image
                    ? asset($return->pickup_image)
                    : null,

                'store_image' => $return->store_image
                    ? asset($return->store_image)
                    : null,

                'buyer_address' => $order?->address
                    ?? $customer?->info?->address
                    ?? 'N/A',

                'rejection_reason' => $return->rejection_reason,
            ];
        });

        // Select the appropriate dashboard view based on the user's role.
        $viewPrefix = $user->role === 'seller' ? 'seller' : 'admin';

        return view(
            "$viewPrefix.returns",
            compact('returns', 'returnsJson', 'deliveryBoys')
        );
    }

    public function assignPartner(Request $request, $id)
    {
        $return = OrderReturn::findOrFail($id);

        $request->validate([
            'delivery_boy_id' => 'required|exists:users,id'
        ]);

        $return->update([
            'delivery_boy_id' => $request->delivery_boy_id,
            'assignment_type' => Auth::user()->role === 'admin'
                ? 'admin'
                : 'seller'
        ]);

        // Notify the assigned delivery partner.
        $deliveryBoy = \App\Models\User::find($request->delivery_boy_id);

        if ($deliveryBoy) {
            $deliveryBoy->notify(
                new \App\Notifications\ReturnAssignedNotification($return)
            );
        }

        // Mark the related return notification as read.
        $admin = Auth::user();

        $admin->unreadNotifications()
            ->where('type', 'App\Notifications\OrderReturnNotification')
            ->where('data->order_id', $return->order_id)
            ->get()
            ->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Delivery partner assigned for pickup!'
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $return = OrderReturn::findOrFail($id);

        $request->validate([
            'status' => 'required|string|in:pending,approved,rejected,completed',
            'rejection_reason' => 'nullable|string|max:500'
        ]);

        $return->status = $request->status;

        if ($request->status === 'rejected') {
            $return->rejection_reason = $request->rejection_reason;

            // Mark the related return notification as read.
            Auth::user()->unreadNotifications()
                ->where('type', 'App\Notifications\OrderReturnNotification')
                ->where('data->order_id', $return->order_id)
                ->get()
                ->markAsRead();
        }

        $return->save();

        // Notify the customer about the return status update.
        try {
            if ($return->user?->email) {
                Mail::to($return->user->email)
                    ->send(new \App\Mail\ReturnStatusMail($return));
            }
        } catch (\Exception $e) {
            Log::error(
                'Return Status Email Failed: ' . $e->getMessage()
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Return request status updated.'
        ]);
    }
}
