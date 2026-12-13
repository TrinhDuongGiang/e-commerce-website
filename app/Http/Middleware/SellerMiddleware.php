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

        if ($guard->check()) {
            $user = $guard->user();

            if ($user->role === 'seller') {
                if ($user->is_blocked) {
                    $guard->logout();
                    $request->session()->regenerateToken();

                    return redirect()->route('seller.login')
                        ->with('error', 'Your account has been blocked by the store administrator!');
                }

                Auth::shouldUse('seller');

                return $next($request);
            }

            return redirect('/')
                ->with('error', 'You do not have seller access!');
        }

        return redirect()->route('seller.login')
            ->with('error', 'Please sign in to access the seller dashboard!');
    }
}

