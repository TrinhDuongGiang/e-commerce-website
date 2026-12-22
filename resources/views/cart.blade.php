@extends('layouts.master')

@section('title', 'Shopping Cart')

@section('content')
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        .cart-select {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            font-size: 0.9rem;
            color: var(--color-text-medium);
        }

        .cart-select input {
            width: 18px;
            height: 18px;
            accent-color: var(--color-primary);
            cursor: pointer;
        }

        .cart-section {
            padding: 60px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .cart-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 40px;
            color: var(--color-text-dark);
        }

        .cart-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 40px;
        }

        @media (max-width: 992px) {
            .cart-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .cart-item {
                grid-template-columns: 80px 1fr;
                padding: 15px;
                gap: 15px;
            }

            .item-image {
                width: 80px;
                height: 80px;
                align-self: flex-start;
            }

            .item-actions {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                grid-column: 1 / -1;
                margin-top: 10px;
                padding-top: 15px;
                border-top: 1px dashed var(--color-border);
            }

            .item-price {
                font-size: 1.1rem;
            }
        }

        .cart-items {
            background: var(--color-white);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--color-border);
            overflow: hidden;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 120px 1fr auto;
            gap: 25px;
            padding: 25px;
            border-bottom: 1px solid var(--color-border);
            align-items: center;
            transition: var(--transition-fast);
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item:hover {
            background: #FAFAFA;
        }

        .item-image {
            width: 120px;
            height: 120px;
            background: #F8F9FA;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .item-image img {
            max-width: 80%;
            max-height: 80%;
            object-fit: contain;
        }

        .item-details h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--color-text-dark);
        }

        .item-category {
            font-size: 0.8rem;
            color: var(--color-text-light);
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 12px;
            display: block;
        }

        .item-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--color-primary);
        }

        .item-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 15px;
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--color-bg-light);
            padding: 5px;
            border-radius: var(--radius-pill);
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: var(--color-white);
            color: var(--color-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 1.2rem;
        }

        .qty-btn:hover:not(:disabled) {
            background: var(--color-primary);
            color: var(--color-white);
        }

        .qty-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .qty-val {
            font-weight: 700;
            min-width: 20px;
            text-align: center;
        }

        .item-total {
            font-weight: 700;
            font-size: 1.1rem;
        }

        .cart-summary {
            background: var(--color-white);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--color-border);
            padding: 30px;
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .summary-title {
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--color-border);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: var(--color-text-medium);
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--color-border);
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--color-text-dark);
        }

        .btn-checkout-page {
            width: 100%;
            background: var(--color-primary);
            color: var(--color-white);
            border: none;
            padding: 16px;
            border-radius: var(--radius-sm);
            font-size: 1rem;
            font-weight: 700;
            margin-top: 30px;
            cursor: pointer;
            transition: var(--transition-fast);
        }

        .btn-checkout-page:hover {
            background: var(--color-primary-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .empty-cart-container {
            text-align: center;
            padding: 100px 0;
            background: var(--color-white);
            border-radius: var(--radius-md);
            border: 1px solid var(--color-border);
        }

        .empty-icon {
            width: 150px;
            height: 150px;
            margin: 0 auto 30px;
            background: var(--color-bg-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-primary);
        }

        /* PAYMENT MODAL STYLES */
        .payment-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(8px);
        }

        .payment-card {
            background: var(--color-white);
            width: 100%;
            max-width: 550px;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            color: var(--color-text-dark);
            border: 1px solid var(--color-border);
        }

        .payment-header {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .payment-header.stripe-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 25px;
        }

        .payment-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-primary);
        }

        .payment-form-group {
            margin-bottom: 25px;
        }

        .payment-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--color-text-medium);
        }

        #card-element {
            background: #F8F9FA;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid var(--color-border);
        }

        .payment-footer {
            display: flex;
            gap: 15px;
            margin-top: 40px;
        }

        .btn-payment {
            flex: 1;
            padding: 16px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-pay-confirm {
            background: var(--color-primary);
            color: white;
            box-shadow: 0 4px 15px rgba(134, 158, 238, 0.3);
        }

        .btn-pay-confirm:hover {
            background: var(--color-primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(134, 158, 238, 0.4);
        }

        .btn-pay-back {
            background: #F0F0F0;
            color: var(--color-text-dark);
            max-width: 120px;
        }

        .btn-pay-back:hover {
            background: #E0E0E0;
        }

        .stripe-error {
            color: #EF4444;
            font-size: 0.85rem;
            margin-top: 10px;
        }

        #payment-total-display {
            font-weight: 700;
            color: var(--color-text-dark);
            font-size: 1.2rem;
        }

        .payment-timer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--color-text-medium);
            padding: 6px 0;
            width: 90px;
            flex-shrink: 0;
            background: #F8F9FA;
            border-radius: var(--radius-pill);
            border: 1px solid var(--color-border);
        }

        .payment-timer svg {
            flex-shrink: 0;
        }

        .payment-timer.warning {
            color: #EF4444;
            background: #FEF2F2;
            border-color: #FECACA;
            animation: timerPulse 1s ease-in-out infinite;
        }

        @keyframes timerPulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.6;
            }
        }

        /* Mobile Responsive Payment Modal */
        @media (max-width: 768px) {
            .payment-card {
                padding: 25px;
                margin: 0 15px;
                border-radius: 15px;
            }

            .payment-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
                margin-bottom: 20px;
            }

            .payment-header h2 {
                font-size: 1.25rem;
            }

            .payment-footer {
                flex-direction: column-reverse;
                margin-top: 25px;
                gap: 10px;
            }

            .btn-pay-back {
                max-width: 100%;
            }

            .btn-payment {
                padding: 14px;
            }
        }

        /* Loading Spinner Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 25px;
            z-index: 10000;
            backdrop-filter: blur(8px);
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.15);
            border-top: 4px solid var(--color-primary);
            border-radius: 50%;
            animation: spinRotate 0.8s linear infinite;
        }

        .loading-spinner.paypal-style {
            border-top-color: #0070ba;
        }

        .loading-text {
            color: #fff;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        @keyframes spinRotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Cart Toast Notification */
        #cart-toast {
            position: fixed !important;
            top: 20px !important;
            right: 20px !important;
            left: auto !important;
            z-index: 20000 !important;

            display: flex;
            align-items: center;
            gap: 10px;

            min-width: 280px;
            max-width: calc(100vw - 40px);
            padding: 12px 24px;

            background: linear-gradient(
                120deg,
                #D5E3FF 0%,
                #E2D8FF 55%,
                #EEDCFF 100%
            );

            color: #293653;
            font-size: 14px;
            font-weight: 500;

            border: 1px solid #C9C9F5;
            border-left: 4px solid #869EEE;
            border-radius: 10px;

            box-shadow: 0 5px 20px rgba(115, 113, 190, 0.25);

            transform: translateX(calc(100% + 40px));
            opacity: 0;
            visibility: hidden;
            pointer-events: none;

            transition:
                transform 0.3s ease,
                opacity 0.3s ease,
                visibility 0.3s ease;
        }

        #cart-toast.show {
            transform: translateX(0);
            opacity: 1;
            visibility: visible;
        }

        #cart-toast.success {
            border-left-color: #28a745;
        }

        #cart-toast.error {
            border-left-color: #dc3545;
        }

        #cart-toast i {
            font-style: normal;
            font-weight: 700;
            font-size: 16px;
        }

        @media (max-width: 480px) {
            #cart-toast {
                top: 12px !important;
                right: 12px !important;
                min-width: 0;
                width: calc(100% - 24px);
            }
        }
    </style>

    <div id="cart-toast" class="toast error">
        <i id="cart-toast-icon">!</i>
        <span id="cart-toast-message"></span>
    </div>

    <div class="loading-overlay" id="loading-overlay">
        <div class="loading-spinner"></div>
        <div class="loading-text">Initializing Payment...</div>
    </div>

    <div class="payment-modal-overlay" id="payment-method-modal">
        <div class="payment-card">
            <div class="payment-header">
                <h2>Select Payment Method</h2>
                <button type="button" id="close-method-modal"
                    style="background:none;border:none;font-size:1.5rem;cursor:pointer;">&times;</button>
            </div>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <button type="button" class="btn-payment btn-pay-confirm" id="btn-choose-stripe">
                    Pay with Stripe
                </button>
                <button type="button" class="btn-payment btn-pay-confirm" id="btn-choose-paypal"
                    style="background: #0070ba; box-shadow: 0 4px 15px rgba(0, 112, 186, 0.3);">
                    Pay with PayPal
                </button>
            </div>
        </div>
    </div>

    <div class="payment-modal-overlay" id="payment-modal">
        <div class="payment-card">
            <div class="payment-header stripe-header">
                <h2>Stripe Payment</h2>
                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-left: auto;">
                    <div class="payment-timer" id="payment-timer">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span id="timer-display">05:00</span>
                    </div>
                    <div id="payment-total-display" style="font-weight: 700;"></div>
                </div>
            </div>

            <form id="payment-form">
                <div class="payment-form-group">
                    <label class="payment-label">Card Details *</label>
                    <div id="card-element"></div>
                    <div id="card-errors" class="stripe-error"></div>
                </div>

                <div class="payment-form-group">
                    <label class="payment-label">Name on Card *</label>
                    <input type="text" id="card-name" placeholder="Name as on card"
                        style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid var(--color-border); background: #F8F9FA; color: var(--color-text-dark);">
                </div>

                <div class="payment-footer">
                    <button type="button" class="btn-payment btn-pay-back" id="close-payment">← Back</button>
                    <button type="submit" class="btn-payment btn-pay-confirm" id="submit-payment">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Pay Now
                    </button>
                </div>
            </form>
        </div>
    </div>

    <section class="cart-section">
        <h1 class="cart-title">Your Cart</h1>

        <div id="cart-content">
            <!-- JS will render content here -->
            <div class="cart-container" id="filled-cart" style="display: none;">
                <div class="cart-items" id="cart-items-list">
                    <!-- Items go here -->
                </div>

                <div class="cart-summary">
                    <h2 class="summary-title">Order Summary</h2>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal-val">{{ currency_symbol() }}0.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>Not included</span>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span id="total-val">{{ currency_symbol() }}0.00</span>
                    </div>
                    <button class="btn-checkout-page">Proceed to Checkout</button>
                </div>
            </div>

            <div class="empty-cart-container" id="empty-cart" style="display: none;">
                <div class="empty-icon">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                </div>
                <h2>Your cart is empty</h2>
                <p style="margin: 15px 0 30px; color: var(--color-text-medium);">Looks like you haven't added anything to
                    your cart yet.</p>
                <a href="{{ route('products') }}" class="btn-checkout-page"
                    style="display: inline-block; width: auto; padding: 15px 40px; text-decoration: none;">Start
                    Shopping</a>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const currencySymbol = @json(currency_symbol());
            const productsData = @json($products);
            const cartItemsList = document.getElementById('cart-items-list');
            const filledCart = document.getElementById('filled-cart');
            const emptyCart = document.getElementById('empty-cart');
            const subtotalVal = document.getElementById('subtotal-val');
            const totalVal = document.getElementById('total-val');

            let cartToastTimeout;

            const showCartToast = (message, type = 'error') => {
                const toast = document.getElementById('cart-toast');
                const toastMessage = document.getElementById('cart-toast-message');
                const toastIcon = document.getElementById('cart-toast-icon');

                clearTimeout(cartToastTimeout);

                toast.className = `toast ${type}`;
                toastMessage.textContent = message;
                toastIcon.textContent = '';

                requestAnimationFrame(() => {
                    toast.classList.add('show');
                });

                cartToastTimeout = setTimeout(() => {
                    toast.classList.remove('show');
                }, 3000);
            };

            const deselectedCartItems = new Set();

            const getSelectedCartItems = () => {
                const selectedItems = {};

                Object.keys(window.cartItems || {}).forEach(id => {
                    if (!deselectedCartItems.has(id)) {
                        selectedItems[id] = window.cartItems[id];
                    }
                });

                return selectedItems;
            };

            const renderCart = () => {
                const items = window.cartItems || {};
                const productIds = Object.keys(items);

                if (productIds.length === 0) {
                    filledCart.style.display = 'none';
                    emptyCart.style.display = 'block';
                    return;
                }

                filledCart.style.display = 'grid';
                emptyCart.style.display = 'none';
                cartItemsList.innerHTML = '';

                let total = 0;
                window.hasUnavailableItems = false;
                window.hasAvailableItems = false;

                productIds.forEach(id => {
                    const item = items[id];
                    const parts = String(id).split('_');
                    const realProductId = typeof item === 'object' && item.productId ? item.productId : parts[0];
                    const product = productsData.find(p => p.id == realProductId);
                    if (!product) return;

                    const qty = typeof item === 'object' ? item.qty : item;
                    const color = typeof item === 'object' && item.color ? item.color : (parts[1] || null);
                    const size = typeof item === 'object' && item.size ? item.size : (parts[2] || null);

                    const isAvailable = product.seller_id ? (product.seller && !product.seller.is_blocked && !product.seller.deleted_at) : true;

                    const isSelected = !deselectedCartItems.has(id);

                    let itemTotal = 0;

                    if (isAvailable) {
                        itemTotal = product.final_price * qty;

                        if (isSelected) {
                            total += itemTotal;
                            window.hasAvailableItems = true;
                        }
                    } else if (isSelected) {
                        window.hasUnavailableItems = true;
                    }

                    const variantsHtml = (color || size) ? `<div style="font-size: 0.85rem; color: #64748B; margin-top: 5px;">
                                ${color ? `<span style="margin-right: 10px;">Color: <strong style="color: #1E293B;">${color}</strong></span>` : ''}
                                ${size ? `<span>Size: <strong style="color: #1E293B;">${size}</strong></span>` : ''}
                            </div>` : '';

                    const unavailableNotice = !isAvailable ? `<div style="color: #EF4444; font-size: 0.85rem; font-weight: 600; margin-top: 8px;">UNAVAILABLE (Seller Account Disabled)</div>` : '';

                    const productDetailUrl = @json(route('product.show', '__PRODUCT_ID__'))
                        .replace('__PRODUCT_ID__', product.id);

                    const itemHtml = `
                                <div class="cart-item" data-id="${id}" ${!isAvailable ? 'style="opacity: 0.7; background: #FFF5F5;"' : ''}>
                                    <div class="item-image" ${!isAvailable ? 'style="filter: grayscale(1);"' : ''}>
                                        <a href="${productDetailUrl}" style="display: block; cursor: pointer;">
                                            <img src="{{ asset('') }}${product.main_image_url}" alt="${product.name}">
                                        </a>
                                    </div>
                                    <div class="item-details">
                                        <label class="cart-select">
                                            <input
                                                type="checkbox"
                                                class="cart-item-checkbox"
                                                data-id="${id}"
                                                ${isSelected ? 'checked' : ''}
                                            >
                                            Select for checkout
                                        </label>

                                        <span class="item-category">${product.category.name}</span>
                                        <h3 style="margin-bottom: 2px;">${product.name}</h3>
                                        ${variantsHtml}
                                        ${unavailableNotice}
                                        <div class="item-price" style="margin-top: 8px;">
                                            ${product.discount_percentage ? `
                                                <span style="text-decoration: line-through; font-size: 0.8rem; color: #9CA3AF; margin-right: 8px;">${currencySymbol}${parseFloat(product.price).toFixed(2)}</span>
                                                <span style="color: #10B981;">${currencySymbol}${parseFloat(product.final_price).toFixed(2)}</span>
                                            ` : `${currencySymbol}${parseFloat(product.price).toFixed(2)}`}
                                        </div>
                                    </div>
                                    <div class="item-actions">
                                        <div class="qty-control">
                                            <button class="qty-btn dec" data-id="${id}">−</button>
                                            <span class="qty-val">${qty}</span>
                                            <button class="qty-btn inc" data-id="${id}" ${!isAvailable ? 'disabled title="Unavailable"' : ''}>+</button>
                                        </div>
                                        <div class="item-total" style="${!isAvailable ? 'text-decoration: line-through; color:#9CA3AF;' : ''}">${currencySymbol}${itemTotal.toLocaleString(undefined, { minimumFractionDigits: 2 })}</div>
                                        <button
                                            class="remove-item-btn"
                                            data-id="${id}"
                                            style="margin-top: 8px; padding: 7px 14px; border: 1px solid #EF4444; border-radius: 6px; background: white; color: #EF4444; cursor: pointer;"
                                        >
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            `;
                    cartItemsList.insertAdjacentHTML('beforeend', itemHtml);
                });

                subtotalVal.innerText = `${currencySymbol}${total.toLocaleString(undefined, { minimumFractionDigits: 2 })}`;
                totalVal.innerText = `${currencySymbol}${total.toLocaleString(undefined, { minimumFractionDigits: 2 })}`;

                attachListeners();
            };

            const attachListeners = () => {
                document.querySelectorAll('.cart-item-checkbox').forEach(checkbox => {
                    checkbox.addEventListener('change', (e) => {
                        const id = e.target.dataset.id;

                        if (e.target.checked) {
                            deselectedCartItems.delete(id);
                        } else {
                            deselectedCartItems.add(id);
                        }

                        renderCart();
                    });
                });

                document.querySelectorAll('.qty-btn.inc').forEach(btn => {
                    btn.onclick = async (e) => {
                        const id = e.currentTarget.dataset.id;
                        const btnConfirm = e.currentTarget;

                        const currentItem = window.cartItems[id];
                        const currentQty = typeof currentItem === 'object'
                            ? currentItem.qty
                            : currentItem;

                        const parts = String(id).split('_');
                        const productId = currentItem?.productId || parts[0];
                        const product = productsData.find(p => p.id == productId);

                        if (product && currentQty >= product.stock_quantity) {
                            showCartToast(
                                `Only ${product.stock_quantity} items available in stock.`,
                                'error'
                            );
                            return;
                        }

                        btnConfirm.disabled = true;

                        try {
                            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                            const response = await fetch('{{ route("products.add-to-cart") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    _token: csrfToken,
                                    product_id: id,
                                    quantity: 1
                                })
                            });

                            const result = await response.json();
                            if (result.success) {
                                const current = window.cartItems[id] || { qty: 0, t: Date.now() };
                                window.cartItems[id] = {
                                    ...current,
                                    qty: (current.qty || 0) + 1,
                                    t: Date.now()
                                };
                                localStorage.setItem(`cart_user_{{ Auth::id() }}`, JSON.stringify(window.cartItems));
                                // Update global badges
                                const totalItems = Object.values(window.cartItems).reduce((a, b) => a + (b.qty || 0), 0);
                                document.querySelectorAll('.cart-badge').forEach(b => b.innerText = totalItems);
                                renderCart();
                            } else {
                                showCartToast(result.message || 'Limit reached', 'error');
                            }
                        } catch (err) { console.error(err); }
                        btnConfirm.disabled = false;
                    };
                });

                document.querySelectorAll('.qty-btn.dec').forEach(btn => {
                    btn.onclick = async (e) => {
                        const id = e.target.dataset.id;
                        const btnConfirm = e.target;
                        btnConfirm.disabled = true;

                        try {
                            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                            const response = await fetch('{{ route("products.remove-from-cart") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    _token: csrfToken,
                                    product_id: id,
                                    quantity: 1
                                })
                            });

                            const result = await response.json();
                            if (result.success) {
                                window.cartItems[id].qty--;
                                if (window.cartItems[id].qty <= 0) delete window.cartItems[id];

                                localStorage.setItem(`cart_user_{{ Auth::id() }}`, JSON.stringify(window.cartItems));
                                // Update global badges
                                const totalItems = Object.values(window.cartItems).reduce((a, b) => a + (b.qty || 0), 0);
                                document.querySelectorAll('.cart-badge').forEach(b => {
                                    b.innerText = totalItems;
                                    if (totalItems === 0) b.style.display = 'none';
                                });
                                renderCart();
                            }
                        } catch (err) { console.error(err); }
                        btnConfirm.disabled = false;
                    };
                });

                document.querySelectorAll('.remove-item-btn').forEach(btn => {
                    btn.onclick = async (e) => {
                        const id = e.currentTarget.dataset.id;
                        const btnConfirm = e.currentTarget;
                        const item = window.cartItems[id];

                        if (!item) return;

                        const quantity = typeof item === 'object' ? item.qty : item;

                        btnConfirm.disabled = true;

                        try {
                            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

                            const response = await fetch('{{ route("products.remove-from-cart") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    _token: csrfToken,
                                    product_id: id,
                                    quantity: quantity
                                })
                            });

                            const result = await response.json();

                            if (result.success) {
                                delete window.cartItems[id];
                                deselectedCartItems.delete(id);

                                localStorage.setItem(
                                    `cart_user_{{ Auth::id() }}`,
                                    JSON.stringify(window.cartItems)
                                );

                                const totalItems = Object.values(window.cartItems).reduce(
                                    (a, b) => a + (typeof b === 'object' ? (b.qty || 0) : b),
                                    0
                                );

                                document.querySelectorAll('.cart-badge').forEach(b => {
                                    b.innerText = totalItems;
                                    if (totalItems === 0) b.style.display = 'none';
                                    else b.style.display = '';
                                });

                                renderCart();
                            } else {
                                alert(result.message || 'Unable to remove this product.');
                            }

                        } catch (err) {
                            console.error(err);
                            alert('Something went wrong. Please try again.');
                        }

                        btnConfirm.disabled = false;
                    };
                });
            };

            // Checkout & Payment Modal Logic
            const stripe = Stripe('{{ env("STRIPE_KEY") }}');
            const elements = stripe.elements();

            // Custom styling for Stripe Elements (matching the site theme)
            const style = {
                base: {
                    color: '#1A1A1A',
                    fontFamily: '"Poppins", sans-serif',
                    fontSmoothing: 'antialiased',
                    fontSize: '16px',
                    '::placeholder': { color: '#888888' },
                    iconColor: '#869EEE'
                },
                invalid: {
                    color: '#EF4444',
                    iconColor: '#EF4444'
                }
            };

            const card = elements.create('card', { style: style, hidePostalCode: true });
            card.mount('#card-element');

            const paymentModal = document.getElementById('payment-modal');
            const btnCheckout = document.querySelector('.btn-checkout-page');
            const closePayment = document.getElementById('close-payment');
            const paymentForm = document.getElementById('payment-form');
            const totalDisplay = document.getElementById('payment-total-display');
            let clientSecret = '';

            const paymentMethodModal = document.getElementById('payment-method-modal');
            const btnChooseStripe = document.getElementById('btn-choose-stripe');
            const btnChoosePayPal = document.getElementById('btn-choose-paypal');
            const closeMethodModal = document.getElementById('close-method-modal');

            btnCheckout.addEventListener('click', () => {
                const items = getSelectedCartItems();

                if (Object.keys(items).length === 0) {
                    alert('Please select at least one product to checkout!');
                    return;
                }

                if (window.hasUnavailableItems) {
                    alert('Please remove unavailable items from your cart before proceeding to checkout.');
                    return;
                }

                if (!window.hasAvailableItems) {
                    alert('You have no available items to checkout.');
                    return;
                }

                paymentMethodModal.style.display = 'flex';
                document.body.classList.add('modal-open');
            });

            closeMethodModal.addEventListener('click', () => {
                paymentMethodModal.style.display = 'none';
                document.body.classList.remove('modal-open');
            });

            btnChoosePayPal.addEventListener('click', async () => {
                const items = getSelectedCartItems();

                if (Object.keys(items).length === 0) {
                    alert('Please select at least one product to checkout.');
                    return;
                }

                paymentMethodModal.style.display = 'none';
                const loadingOverlay = document.getElementById('loading-overlay');
                const spinner = loadingOverlay.querySelector('.loading-spinner');
                spinner.classList.add('paypal-style');
                const loadingText = loadingOverlay.querySelector('.loading-text');
                loadingText.innerText = 'Initializing PayPal Payment...';
                loadingOverlay.style.display = 'flex';

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                    const response = await fetch('{{ route("paypal.checkout") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            _token: csrfToken,
                            cart_items: items
                        })
                    });

                    const data = await response.json();

                    if (data.approve_link) {
                        window.location.href = data.approve_link;
                    } else {
                        loadingOverlay.style.display = 'none';
                        alert('Error: ' + (data.error || 'Could not initialize PayPal checkout'));
                    }
                } catch (err) {
                    console.error(err);
                    loadingOverlay.style.display = 'none';
                    alert('An error occurred.');
                }
            });

            btnChooseStripe.addEventListener('click', async () => {
                const items = getSelectedCartItems();

                if (Object.keys(items).length === 0) {
                    alert('Please select at least one product to checkout.');
                    return;
                }

                paymentMethodModal.style.display = 'none';
                const loadingOverlay = document.getElementById('loading-overlay');
                const spinner = loadingOverlay.querySelector('.loading-spinner');
                spinner.classList.remove('paypal-style');
                const loadingText = loadingOverlay.querySelector('.loading-text');
                loadingText.innerText = 'Initializing Stripe Payment...';
                loadingOverlay.style.display = 'flex';

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                    const response = await fetch('{{ route("checkout") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            _token: csrfToken,
                            cart_items: items
                        })
                    });

                    const data = await response.json();
                    document.getElementById('loading-overlay').style.display = 'none';

                    if (data.clientSecret) {
                        clientSecret = data.clientSecret;
                        totalDisplay.innerText = `Total: ${currencySymbol}${parseFloat(data.total).toLocaleString(undefined, { minimumFractionDigits: 2 })}`;
                        document.getElementById('submit-payment').innerText = `Pay ${currencySymbol}${parseFloat(data.total).toLocaleString(undefined, { minimumFractionDigits: 2 })}`;
                        paymentModal.style.display = 'flex';
                        document.body.classList.add('modal-open');

                        // Start 5-minute countdown timer
                        startPaymentTimer();

                        // Auto-focus the card field
                        setTimeout(() => card.focus(), 100);
                    } else {
                        alert('Error: ' + (data.error || 'Could not initialize payment'));
                    }
                } catch (err) {
                    console.error(err);
                    document.getElementById('loading-overlay').style.display = 'none';
                    alert('An error occurred.');
                }
                btnChooseStripe.disabled = false;
                btnChooseStripe.innerText = 'Pay with Stripe';
            });

            closePayment.addEventListener('click', () => {
                closePaymentModal();
            });

            // Payment Timer Logic
            let paymentTimerInterval = null;

            function startPaymentTimer() {
                clearInterval(paymentTimerInterval);
                let timeLeft = 300; // 5 minutes in seconds
                const timerDisplay = document.getElementById('timer-display');
                const timerContainer = document.getElementById('payment-timer');
                timerContainer.classList.remove('warning');

                updateTimerDisplay(timeLeft, timerDisplay);

                paymentTimerInterval = setInterval(() => {
                    timeLeft--;
                    updateTimerDisplay(timeLeft, timerDisplay);

                    // Add warning style when less than 60 seconds
                    if (timeLeft <= 60) {
                        timerContainer.classList.add('warning');
                    }

                    if (timeLeft <= 0) {
                        clearInterval(paymentTimerInterval);
                        closePaymentModal();
                        alert('Payment session expired. Please try checkout again.');
                    }
                }, 1000);
            }

            function updateTimerDisplay(seconds, el) {
                const mins = Math.floor(seconds / 60).toString().padStart(2, '0');
                const secs = (seconds % 60).toString().padStart(2, '0');
                el.textContent = `${mins}:${secs}`;
            }

            function closePaymentModal() {
                paymentModal.style.display = 'none';
                document.body.classList.remove('modal-open');
                clearInterval(paymentTimerInterval);
            }

            paymentForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const cardName = document.getElementById('card-name').value;
                if (!cardName) {
                    alert('Please enter the name on the card.');
                    document.getElementById('card-name').focus();
                    return;
                }

                const submitBtn = document.getElementById('submit-payment');
                submitBtn.disabled = true;
                submitBtn.innerText = 'Processing...';

                const { paymentIntent, error } = await stripe.confirmCardPayment(clientSecret, {
                    payment_method: {
                        card: card,
                        billing_details: {
                            name: cardName
                        }
                    }
                });

                if (error) {
                    document.getElementById('card-errors').textContent = error.message;
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Pay Now';
                } else {
                    if (paymentIntent.status === 'succeeded') {
                        window.location.href = '{{ route("checkout.success") }}';
                    }
                }
            });

            // Focus Name field when Enter is pressed in Card field
            card.on('change', (event) => {
                if (event.complete) {
                    // Optional: Auto-focus name when card is finished? 
                    // Let's stick to the Enter request.
                }
            });

            // The card element is in an iframe, but Stripe allows listening to escape/etc.
            // For custom Enter behavior, we listen on the input field for name:
            document.getElementById('card-name').addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    paymentForm.requestSubmit(); // Triggers the submit event
                }
            });

            // Listen for Enter inside the Stripe Element container
            document.getElementById('card-element').addEventListener('keydown', (e) => {
                // Note: This might only catch keys that bubble out of the iframe
                if (e.key === 'Enter') {
                    document.getElementById('card-name').focus();
                }
            });

            // Initial render
            setTimeout(renderCart, 100);
        });
    </script>
@endsection