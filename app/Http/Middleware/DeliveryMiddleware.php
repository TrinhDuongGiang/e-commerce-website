<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DeliveryMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('delivery');

        if ($guard->check()) {
            $user = $guard->user();

            if ($user->role === 'delivery_boy') {
                Auth::shouldUse('delivery');

                return $next($request);
            }

            return redirect('/')
                ->with('error', 'You do not have delivery access!');
        }

        return redirect()->route('delivery.login')
            ->with('error', 'Please sign in to access the delivery dashboard!');
    }
}
