<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('admin');

        if ($guard->check()) {
            $user = $guard->user();

            if ($user->role === 'admin') {
                if ($user->is_blocked) {
                    $guard->logout();
                    $request->session()->regenerateToken();

                    return redirect()->route('admin.login')
                        ->with('error', 'Your admin account has been suspended!');
                }

                Auth::shouldUse('admin');

                return $next($request);
            }

            return redirect('/')
                ->with('error', 'You do not have admin access!');
        }

        return redirect()->route('admin.login')
            ->with('error', 'Please sign in to access the admin dashboard!');
    }
}

