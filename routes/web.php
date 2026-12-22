<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/500', function () {
    return view('errors.500');
});

Route::get('/', function () {
    $products = \App\Models\Product::with(['category', 'seller', 'admin'])->availableForBuyers()->where('is_new', true)->latest()->take(4)->get();
    if ($products->isEmpty()) {
        $products = \App\Models\Product::with(['category', 'seller', 'admin'])->availableForBuyers()->latest()->take(4)->get();
    }
    $banners = \App\Models\Banner::where('is_active', true)->orderBy('order')->get();
    return view('index', compact('products', 'banners'));
})->name('home');

Route::get('/products', [\App\Http\Controllers\ProductController::class, 'publicIndex'])->name('products');
Route::post('/products/add-to-cart', [\App\Http\Controllers\ProductController::class, 'deductStock'])->name('products.add-to-cart');
Route::post('/products/remove-from-cart', [\App\Http\Controllers\ProductController::class, 'returnStock'])->name('products.remove-from-cart');
Route::get('/cart', function () {
    $products = \App\Models\Product::with([
        'category',
        'seller' => function ($q) {
            $q->withTrashed();
        }
    ])->get();
    return view('cart', compact('products'));
})->name('cart');

Route::middleware('auth')->group(function () {
    Route::post('/checkout', [\App\Http\Controllers\StripeController::class, 'checkout'])->name('checkout');
    Route::get('/checkout/success', [\App\Http\Controllers\StripeController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/cancel', [\App\Http\Controllers\StripeController::class, 'cancel'])->name('checkout.cancel');

    Route::post('/paypal/checkout', [\App\Http\Controllers\PayPalController::class, 'checkout'])->name('paypal.checkout');
    Route::get('/paypal/success', [\App\Http\Controllers\PayPalController::class, 'success'])->name('paypal.success');
    Route::get('/paypal/cancel', [\App\Http\Controllers\PayPalController::class, 'cancel'])->name('paypal.cancel');
    Route::get('/payment/success', function () {
        $purchasedCartKeys = session('purchasedCartKeys', []);

        session()->forget('purchasedCartKeys');

        return view('checkout-success', [
            'purchasedCartKeys' => $purchasedCartKeys,
        ]);
    })->name('payment.success');
});

Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'publicIndex'])->name('categories');

Route::get('/offers', function () {
    $products = \App\Models\Product::with('category')->availableForBuyers()->whereNotNull('discount_percentage')->where('discount_percentage', '>', 0)->latest()->get();
    return view('offers', compact('products'));
})->name('offers');

// Product Detail Page
Route::get('/product/{id}', [\App\Http\Controllers\ProductController::class, 'show'])->name('product.show');

// Customer Review Routes
Route::middleware('auth:web')->group(function () {
    Route::post('/product/{id}/review', [\App\Http\Controllers\ReviewController::class, 'store'])
        ->name('product.review.store');

    Route::delete('/review/{id}', [\App\Http\Controllers\ReviewController::class, 'destroy'])
        ->name('product.review.delete');
});

// Admin and Seller Review Routes
Route::middleware('auth:admin,seller')->group(function () {
    Route::post('/review/{id}/reply', [\App\Http\Controllers\ReviewController::class, 'storeReply'])
        ->name('review.reply.store');

    Route::get('/product/{productId}/reviews', [\App\Http\Controllers\ReviewController::class, 'getProductReviews'])
        ->name('product.reviews.get');
});

use App\Http\Controllers\AuthController;

// User Routes
Route::get('/sign-in', function () {
    return view('login');
})->name('sign-in');

Route::get('/login', function () {
    return redirect()->route('sign-in');
})->name('login');

Route::post('/sign-in', [AuthController::class, 'signin'])->name('sign-in.post');

// Sign Up
Route::get('/sign-up', function () {
    return view('register');
})->name('sign-up');

Route::post('/sign-up', [AuthController::class, 'signup'])->name('sign-up.post');
Route::post('/check-email', [AuthController::class, 'checkEmail']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/resend-otp', [AuthController::class, 'resendOtp']);

// Forgot Password Routes
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password/check', [AuthController::class, 'forgotPasswordCheck'])->name('password.email');

Route::get('/forgot-password/verify', function () {
    return view('auth.verify-reset-otp');
})->name('password.verify');

Route::post('/forgot-password/verify', [AuthController::class, 'verifyResetOtp'])->name('password.verify.post');

Route::get('/forgot-password/reset', function () {
    $verifiedAt = session('reset_otp_verified_at');
    if (!session('reset_otp_verified') || !$verifiedAt || (now()->timestamp - $verifiedAt > 300)) {
        session()->forget(['reset_data', 'reset_otp_verified', 'reset_otp_verified_at']);
        abort(404);
    }
    return view('auth.reset-password');
})->name('password.reset');

Route::post('/forgot-password/reset', [AuthController::class, 'resetPassword'])->name('password.update');

Route::post('/forgot-password/resend-otp', [AuthController::class, 'resendResetOtp'])->name('password.resend');

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
Route::post('/dashboard/orders/{id}/cancel', [\App\Http\Controllers\DashboardController::class, 'cancelOrder'])->name('orders.cancel')->middleware('auth');
Route::post('/dashboard/orders/{id}/return', [\App\Http\Controllers\DashboardController::class, 'returnOrder'])->name('orders.return')->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/sse/stream', [\App\Http\Controllers\SSEController::class, 'stream'])->name('sse.stream')->middleware('auth');

// Delivery Routes
Route::prefix('delivery')->name('delivery.')->group(function () {
    Route::get('/', function () {
        if (\Illuminate\Support\Facades\Auth::guard('delivery')->check()) {
            return redirect()->route('delivery.dashboard');
        }

        return redirect()->route('delivery.login');
    });

    Route::get('/sign-in', function () {
        return view('delivery.login');
    })->name('login');

    Route::get('/sign-up', function () {
        return view('delivery.register');
    })->name('register');

    Route::post('/sign-in', [\App\Http\Controllers\DeliveryController::class, 'login'])->name('login.post');
    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        \Illuminate\Support\Facades\Auth::guard('delivery')->logout();

        $request->session()->regenerateToken();

        return redirect()->route('delivery.login');
    })->name('logout');
    Route::post('/sign-up', [\App\Http\Controllers\AuthController::class, 'deliveryRegister'])->name('register.post');
    Route::post('/verify-otp', [\App\Http\Controllers\AuthController::class, 'deliveryVerifyOtp'])->name('verify-otp.post');
    Route::post('/resend-otp', [\App\Http\Controllers\AuthController::class, 'deliveryResendOtp'])->name('resend-otp.post');

    Route::middleware('delivery')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\DeliveryController::class, 'dashboard'])->name('dashboard');
        Route::get('/work', [\App\Http\Controllers\DeliveryController::class, 'work'])->name('work');
        Route::get('/stores', [\App\Http\Controllers\DeliveryController::class, 'stores'])->name('stores');
        Route::get('/history', [\App\Http\Controllers\DeliveryController::class, 'history'])->name('history');
        Route::post('/apply/{storeOwnerId}', [\App\Http\Controllers\DeliveryController::class, 'apply'])->name('apply');
        Route::post('/take-order/{id}', [\App\Http\Controllers\DeliveryController::class, 'takeOrder'])->name('take-order');
        Route::post('/verify-delivery/{id}', [\App\Http\Controllers\DeliveryController::class, 'verifyDelivery'])->name('verify-delivery');
        Route::post('/accept-return/{id}', [\App\Http\Controllers\DeliveryController::class, 'acceptReturn'])->name('accept-return');
        Route::post('/pickup-return/{id}', [\App\Http\Controllers\DeliveryController::class, 'pickupReturn'])->name('pickup-return');
        Route::post('/dropoff-return/{id}', [\App\Http\Controllers\DeliveryController::class, 'dropoffReturn'])->name('dropoff-return');
        Route::get('/notifications/poll', [\App\Http\Controllers\NotificationController::class, 'poll'])->name('notifications.poll');
    });
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        if (\Illuminate\Support\Facades\Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('admin.login');
    });

    Route::get('/sign-in', function () {
        return view('admin.login');
    })->name('login');

    Route::post('/sign-in', [\App\Http\Controllers\AuthController::class, 'adminSignin'])->name('login.post');
    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        \Illuminate\Support\Facades\Auth::guard('admin')->logout();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    })->name('logout');

    Route::get('/sign-up', function () {
        return view('admin.register');
    })->name('register');

    Route::post('/sign-up', [\App\Http\Controllers\AuthController::class, 'adminRegister'])->name('register.post');
    Route::post('/verify-otp', [\App\Http\Controllers\AuthController::class, 'adminVerifyOtp'])->name('verify-otp.post');
    Route::post('/resend-otp', [\App\Http\Controllers\AuthController::class, 'adminResendOtp'])->name('resend-otp.post');

    // Protected Admin Routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/settings/sellers', [\App\Http\Controllers\AdminSellerController::class, 'index'])->name('sellers');
        Route::delete('/settings/sellers/{id}', [\App\Http\Controllers\AdminSellerController::class, 'destroySeller'])->name('sellers.destroy');
        Route::patch('/settings/sellers/{id}/toggle-block', [\App\Http\Controllers\AdminSellerController::class, 'toggleBlock'])->name('sellers.toggle-block');
        Route::patch('/settings/sellers/{id}/approve', [\App\Http\Controllers\AdminSellerController::class, 'approveSeller'])->name('sellers.approve');
        Route::patch('/settings/sellers/{id}/reject', [\App\Http\Controllers\AdminSellerController::class, 'rejectSeller'])->name('sellers.reject');
        Route::get('/settings/admin-accounts', [\App\Http\Controllers\AdminSellerController::class, 'adminIndex'])->name('accounts');
        Route::post('/settings/admin-accounts', [\App\Http\Controllers\AdminSellerController::class, 'storeAdmin'])->name('accounts.store');
        Route::patch('/settings/admin-accounts/{id}', [\App\Http\Controllers\AdminSellerController::class, 'updateAdmin'])->name('accounts.update');
        Route::delete('/settings/admin-accounts/{id}', [\App\Http\Controllers\AdminSellerController::class, 'destroyAdmin'])->name('accounts.destroy');
        Route::patch('/settings/admin-accounts/{id}/toggle-block', [\App\Http\Controllers\AdminSellerController::class, 'toggleAdminBlock'])->name('accounts.toggle-block');
        Route::get('/dashboard', [\App\Http\Controllers\AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/analytics', [\App\Http\Controllers\AdminDashboardController::class, 'getAnalytics'])->name('dashboard.analytics');

        Route::get('/products', [\App\Http\Controllers\ProductController::class, 'index'])->name('products');
        // Realtime product updates
        Route::get('/products/poll', [ProductController::class, 'pollProducts'])
            ->name('products.poll');
        Route::post('/products', [\App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{id}', [\App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
        Route::patch('/products/{id}/quick', [\App\Http\Controllers\ProductController::class, 'quickUpdate'])->name('products.quick-update');
        Route::delete('/products/{id}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('products.delete');

        Route::get('/reviews', function () {
            return view('admin.reviews-enhanced');
        })->name('reviews');

        Route::get('/api/reviews/all', [\App\Http\Controllers\ReviewController::class, 'getAllReviewsForAdmin'])->name('reviews.all');

        Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders');
        Route::patch('/orders/{id}/status', [\App\Http\Controllers\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('/orders/{id}/assign', [\App\Http\Controllers\OrderController::class, 'assignPartner'])->name('orders.assign');
        Route::post('/orders/{id}/refund', [\App\Http\Controllers\OrderController::class, 'refundOrder'])->name('orders.refund');

        Route::get('/returns', [\App\Http\Controllers\ReturnRequestController::class, 'index'])->name('returns');
        Route::patch('/returns/{id}/status', [\App\Http\Controllers\ReturnRequestController::class, 'updateStatus'])->name('returns.status');
        Route::post('/returns/{id}/assign', [\App\Http\Controllers\ReturnRequestController::class, 'assignPartner'])->name('returns.assign');

        Route::get('/customers', [\App\Http\Controllers\CustomerController::class, 'index'])->name('customers');

        Route::get('/delivery-partners', [\App\Http\Controllers\AdminDeliveryController::class, 'index'])->name('delivery');
        Route::patch('/delivery-partners/{id}/status', [\App\Http\Controllers\AdminDeliveryController::class, 'updateStatus'])->name('delivery.status');
        Route::get('/delivery/assign-work', [\App\Http\Controllers\AdminDeliveryController::class, 'assignWork'])->name('delivery.assign-work');
        Route::patch('/delivery/fee/{id}', [\App\Http\Controllers\AdminDeliveryController::class, 'updateFee'])->name('delivery.update-fee');
        Route::delete('/delivery/release/{id}', [\App\Http\Controllers\AdminDeliveryController::class, 'releasePartner'])->name('delivery.release');

        Route::get('/notifications/poll', [\App\Http\Controllers\NotificationController::class, 'poll'])->name('notifications.poll');
        Route::patch('/notifications/{id}/dismiss', [\App\Http\Controllers\NotificationController::class, 'dismiss'])->name('notifications.dismiss');
        // SSE route moved to general auth group below

        Route::get('/settings/auto-delete', [\App\Http\Controllers\SiteSettingController::class, 'autoDeleteIndex'])->name('settings.auto-delete');
        Route::post('/settings/auto-delete', [\App\Http\Controllers\SiteSettingController::class, 'updateAutoDelete'])->name('settings.auto-delete.update');
        Route::post('/settings/auto-delete/run', [\App\Http\Controllers\SiteSettingController::class, 'runCleanup'])->name('settings.auto-delete.run');

        Route::get('/settings/categories', [\App\Http\Controllers\CategoryController::class, 'index'])->name('categories');
        Route::post('/settings/categories', [\App\Http\Controllers\CategoryController::class, 'store'])->name('categories.store');
        Route::put('/settings/categories/{id}', [\App\Http\Controllers\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/settings/categories/{id}', [\App\Http\Controllers\CategoryController::class, 'destroy'])->name('categories.delete');

        Route::get('/settings/currency', [\App\Http\Controllers\CurrencyController::class, 'index'])->name('currency');
        Route::post('/settings/currency', [\App\Http\Controllers\CurrencyController::class, 'update'])->name('currency.update');

        Route::get('/settings/banners', [\App\Http\Controllers\BannerController::class, 'index'])->name('banners');
        Route::post('/settings/banners', [\App\Http\Controllers\BannerController::class, 'store'])->name('banners.store');
        Route::put('/settings/banners/{id}', [\App\Http\Controllers\BannerController::class, 'update'])->name('banners.update');
        Route::delete('/settings/banners/{id}', [\App\Http\Controllers\BannerController::class, 'destroy'])->name('banners.delete');
    });
});

// Seller Routes
Route::prefix('seller')->name('seller.')->group(function () {
    Route::get('/', function () {
        if (\Illuminate\Support\Facades\Auth::guard('seller')->check()) {
            return redirect()->route('seller.dashboard');
        }

        return redirect()->route('seller.login');
    });

    Route::get('/sign-in', function () {
        return view('seller.login');
    })->name('login');

    Route::post('/sign-in', [\App\Http\Controllers\AuthController::class, 'sellerSignin'])->name('login.post');
    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        \Illuminate\Support\Facades\Auth::guard('seller')->logout();

        $request->session()->regenerateToken();

        return redirect()->route('seller.login');
    })->name('logout');

    Route::get('/sign-up', function () {
        $admins = \App\Models\User::where('role', 'admin')->get();
        return view('seller.register', compact('admins'));
    })->name('register');

    Route::post('/sign-up', [\App\Http\Controllers\AuthController::class, 'sellerRegister'])->name('register.post');
    Route::post('/verify-otp', [\App\Http\Controllers\AuthController::class, 'sellerVerifyOtp'])->name('verify-otp.post');
    Route::post('/resend-otp', [\App\Http\Controllers\AuthController::class, 'sellerResendOtp'])->name('resend-otp.post');

    Route::middleware(['seller'])->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\SellerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/analytics', [\App\Http\Controllers\SellerDashboardController::class, 'getAnalytics'])->name('dashboard.analytics');

        // Product Reviews
        Route::get('/reviews', function () {
            return view('seller.reviews');
        })->name('reviews');

        Route::get('/api/reviews/all', [\App\Http\Controllers\ReviewController::class, 'getAllReviewsForAdmin'])
            ->name('reviews.all');

        Route::get('/products', [\App\Http\Controllers\ProductController::class, 'index'])->name('products');
        // Realtime product updates
        Route::get('/products/poll', [ProductController::class, 'pollProducts'])
            ->name('products.poll');
        Route::post('/join-store', [\App\Http\Controllers\ProductController::class, 'joinStore'])->name('join-store');
        Route::post('/products', [\App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{id}', [\App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
        Route::patch('/products/{id}/quick', [\App\Http\Controllers\ProductController::class, 'quickUpdate'])->name('products.quick-update');
        Route::delete('/products/{id}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('products.delete');

        Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders');
        Route::patch('/orders/{id}/status', [\App\Http\Controllers\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('/orders/{id}/assign', [\App\Http\Controllers\OrderController::class, 'assignPartner'])->name('orders.assign');
        Route::post('/orders/{id}/refund', [\App\Http\Controllers\OrderController::class, 'refundOrder'])->name('orders.refund');

        Route::get('/returns', [\App\Http\Controllers\ReturnRequestController::class, 'index'])->name('returns');
        Route::patch('/returns/{id}/status', [\App\Http\Controllers\ReturnRequestController::class, 'updateStatus'])->name('returns.status');
        Route::post('/returns/{id}/assign', [\App\Http\Controllers\ReturnRequestController::class, 'assignPartner'])->name('returns.assign');

        Route::get('/delivery-partners', [\App\Http\Controllers\AdminDeliveryController::class, 'index'])->name('delivery');
        Route::patch('/delivery-partners/{id}/status', [\App\Http\Controllers\AdminDeliveryController::class, 'updateStatus'])->name('delivery.status');
        Route::get('/delivery/assign-work', [\App\Http\Controllers\AdminDeliveryController::class, 'assignWork'])->name('delivery.assign-work');
        Route::patch('/delivery/fee/{id}', [\App\Http\Controllers\AdminDeliveryController::class, 'updateFee'])->name('delivery.update-fee');
        Route::delete('/delivery/release/{id}', [\App\Http\Controllers\AdminDeliveryController::class, 'releasePartner'])->name('delivery.release');

        Route::get('/notifications/poll', [\App\Http\Controllers\NotificationController::class, 'poll'])->name('notifications.poll');
        Route::patch('/notifications/{id}/dismiss', [\App\Http\Controllers\NotificationController::class, 'dismiss'])->name('notifications.dismiss');

        Route::get('/customers', [\App\Http\Controllers\CustomerController::class, 'index'])->name('customers');

        Route::get('/settings', function () {
            $user = auth()->user()->load('info');

            return view('seller.settings', compact('user'));
        })->name('settings');

        Route::put('/settings/personal-information', [
            \App\Http\Controllers\SellerSettingsController::class,
            'updatePersonalInformation'
        ])->name('settings.personal-information.update');

        Route::put('/settings/security', [
            \App\Http\Controllers\SellerSettingsController::class,
            'updatePassword'
        ])->name('settings.security.update');

        Route::get('/settings/auto-delete', [\App\Http\Controllers\SiteSettingController::class, 'autoDeleteIndex'])->name('settings.auto-delete');
        Route::post('/settings/auto-delete', [\App\Http\Controllers\SiteSettingController::class, 'updateAutoDelete'])->name('settings.auto-delete.update');
        Route::post('/settings/auto-delete/run', [\App\Http\Controllers\SiteSettingController::class, 'runCleanup'])->name('settings.auto-delete.run');





    });
});
