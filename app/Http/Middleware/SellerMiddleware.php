<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SellerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('seller');

        if (!$guard->check()) {
            return redirect()->route('seller.login')
                ->with('error', 'Please sign in to access the seller dashboard!');
        }

        $user = $guard->user();

        if ($user->role !== 'seller') {
            return redirect('/')
                ->with('error', 'You do not have seller access!');
        }

        if ($user->is_blocked) {
            $guard->logout();
            $request->session()->regenerateToken();

            return redirect()->route('seller.login')
                ->with('error', 'Your account has been blocked by the store administrator!');
        }

        Auth::shouldUse('seller');

        $assignment = $user->sellerAssignments()
            ->latest()
            ->first();

        $status = $assignment?->status ?? 'pending';

        // Allow rejected sellers to submit an approval request again.
        if (
            $request->routeIs('seller.join-store') &&
            $status === 'rejected'
        ) {
            return $next($request);
        }

        // Block all other Seller routes until approval.
        if ($status !== 'approved') {
            return response()->view('seller.approval-status', [
                'status' => $status,
                'admin' => $assignment?->admin,
                'approvalMode' => true,
            ]);
        }

        return $next($request);
    }
}
