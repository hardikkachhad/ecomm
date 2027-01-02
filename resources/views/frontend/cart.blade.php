@extends('layouts.app')

@section('title', 'Shopping Cart - GAP Publications House')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6 sm:mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Your Shopping Cart</h1>
            <p class="text-sm text-slate-500 mt-1">Review your selected products and place your order.</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-blue-600 hover:text-orange-600 hover:underline">
            &larr; Continue Shopping
        </a>
    </div>

    @if(empty($cartItems))
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center shadow-sm">
            <div class="w-16 h-16 mx-auto rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-slate-900">Your cart is empty</h2>
            <p class="text-sm text-slate-500 mt-1">Browse our products and click Add to Cart to see items here.</p>
            <a href="{{ route('home') }}" class="inline-block mt-6 px-6 py-3 rounded-xl bg-orange-500 text-white font-bold hover:bg-orange-600 transition">
                Browse Products
            </a>
        </div>
    @else
        <div id="cart-grid" data-home-url="{{ route('home') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-4">
                @foreach($cartItems as $item)
                    @php $product = $item['product']; @endphp
                    <div id="cart-item-row-{{ $product->id }}"
                         class="cart-item-row bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-5 shadow-sm transition">
                        <div class="flex items-center gap-4 flex-1 min-w-0 w-full">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                 class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl object-cover bg-slate-100 shrink-0">

                            <div class="flex-1 min-w-0">
                                @if($product->category)
                                    <span class="text-xs font-semibold text-blue-600">{{ $product->category->name }}</span>
                                @endif
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 truncate">
                                    <a href="{{ route('categories.products.show', ['category' => $product->category->slug, 'product' => $product->slug]) }}" class="hover:text-blue-600">{{ $product->name }}</a>
                                </h3>
                                <p class="text-sm text-slate-500 mt-0.5">Unit Price: ₹{{ number_format($product->price, 2) }}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-2 sm:gap-3 w-full sm:w-auto pt-3 sm:pt-0 border-t sm:border-0 border-slate-100">
                            <div class="inline-flex items-center rounded-xl border border-slate-300 bg-white overflow-hidden shrink-0">
                                <button type="button"
                                        class="cart-qty-step px-2 sm:px-2.5 py-1.5 text-slate-600 hover:bg-slate-100 font-bold text-sm"
                                        data-step="-1"
                                        data-product-id="{{ $product->id }}"
                                        data-update-url="{{ route('cart.update', $product) }}">&minus;</button>
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ max(1, $product->stock) }}"
                                       placeholder="Qty"
                                       data-product-id="{{ $product->id }}"
                                       data-update-url="{{ route('cart.update', $product) }}"
                                       class="cart-qty-input w-10 sm:w-12 py-1.5 text-center text-sm font-bold text-slate-900 focus:outline-none">
                                <button type="button"
                                        class="cart-qty-step px-2 sm:px-2.5 py-1.5 text-slate-600 hover:bg-slate-100 font-bold text-sm"
                                        data-step="1"
                                        data-product-id="{{ $product->id }}"
                                        data-update-url="{{ route('cart.update', $product) }}">&plus;</button>
                            </div>

                            <div class="text-right min-w-0 sm:min-w-[96px]">
                                <span class="text-xs text-slate-400 block">Subtotal</span>
                                <span id="cart-subtotal-{{ $product->id }}" class="font-extrabold text-slate-900 text-sm sm:text-base whitespace-nowrap">₹{{ number_format($item['subtotal'], 2) }}</span>
                            </div>

                            <button type="button"
                                    class="cart-remove-btn p-2 rounded-lg text-red-500 hover:bg-red-50 transition"
                                    title="Remove"
                                    data-product-id="{{ $product->id }}"
                                    data-product-name="{{ $product->name }}"
                                    data-remove-url="{{ route('cart.remove', $product) }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach

                <div class="flex justify-end">
                    <button type="button" id="clear-cart-btn" data-clear-url="{{ route('cart.clear') }}"
                            class="text-sm font-semibold text-red-600 hover:underline">
                        Clear Cart
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm h-fit lg:sticky lg:top-24 space-y-6">
                <h2 class="text-xl font-extrabold text-slate-900">Order Summary</h2>

                <div class="space-y-2 text-sm border-b border-slate-100 pb-4">
                    <div class="flex justify-between text-slate-600">
                        <span>Items (<span id="summary-item-count">{{ collect($cartItems)->sum('quantity') }}</span>)</span>
                        <span id="summary-subtotal">₹{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Shipping</span>
                        <span class="text-emerald-600 font-semibold">Free</span>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-base font-bold text-slate-900">Total Amount</span>
                    <span id="summary-total" class="text-2xl font-extrabold text-blue-600">₹{{ number_format($total, 2) }}</span>
                </div>

                @auth
                    <form action="{{ route('checkout.buy') }}" method="POST" class="space-y-4 pt-2 border-t border-slate-100">
                        @csrf
                        <div>
                            <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Phone Number</label>
                            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="e.g. 9876543210"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label for="shipping_address" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Shipping Address</label>
                            <textarea id="shipping_address" name="shipping_address" rows="3" required placeholder="House/Flat No, Street, City, Pincode"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">{{ old('shipping_address') }}</textarea>
                        </div>

                        <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Bank Card Details</span>
                                <span class="text-[11px] font-semibold text-orange-600">Secure Payment</span>
                            </div>

                            <div>
                                <label for="bank_name" class="block text-xs font-semibold text-slate-600 mb-1">Bank Name</label>
                                <input id="bank_name" type="text" name="bank_name" value="{{ old('bank_name') }}" required placeholder="e.g. HDFC Bank / SBI / ICICI"
                                       class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>

                            <div>
                                <label for="card_holder" class="block text-xs font-semibold text-slate-600 mb-1">Cardholder Name</label>
                                <input id="card_holder" type="text" name="card_holder" value="{{ old('card_holder', auth()->user()->name) }}" required placeholder="Name on card"
                                       class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>

                            <div>
                                <label for="card_number" class="block text-xs font-semibold text-slate-600 mb-1">Card Number (16 digits)</label>
                                <input id="card_number" type="text" name="card_number" inputmode="numeric" maxlength="19" required
                                       placeholder="1234 5678 9012 3456" autocomplete="cc-number"
                                       class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm tracking-wider focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="card_expiry" class="block text-xs font-semibold text-slate-600 mb-1">Expiry (MM/YY)</label>
                                    <input id="card_expiry" type="text" name="card_expiry" value="{{ old('card_expiry') }}" inputmode="numeric" maxlength="5" required
                                           placeholder="08/28" autocomplete="cc-exp"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                </div>
                                <div>
                                    <label for="card_cvv" class="block text-xs font-semibold text-slate-600 mb-1">CVV</label>
                                    <input id="card_cvv" type="password" name="card_cvv" inputmode="numeric" maxlength="4" required
                                           placeholder="123" autocomplete="cc-csc"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-orange-500 hover:from-blue-700 hover:to-orange-600 text-white font-extrabold shadow-sm transition">
                            Pay &amp; Place Order
                        </button>
                    </form>
                @else
                    <div class="rounded-2xl bg-orange-50 border border-orange-200 p-4 space-y-3">
                        <p class="text-sm font-bold text-orange-900">Login Required Before Buying</p>
                        <p class="text-xs text-orange-800">
                            Please sign in (or create an account) first to place your order. Your cart items will stay saved!
                        </p>
                        <div class="flex flex-col gap-2 pt-1">
                            <a href="{{ route('login', ['redirect' => route('cart.index')]) }}"
                               class="w-full text-center py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm transition">
                                Login to Buy
                            </a>
                            <a href="{{ route('register') }}"
                               class="w-full text-center py-2.5 rounded-xl bg-white border border-orange-300 text-orange-700 font-semibold text-sm hover:bg-orange-100 transition">
                                New Customer? Register
                            </a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const cardInput = document.getElementById('card_number');
        const expiryInput = document.getElementById('card_expiry');
        const cvvInput = document.getElementById('card_cvv');

        cardInput?.addEventListener('input', function (e) {
            const digits = e.target.value.replace(/\D/g, '').slice(0, 16);
            e.target.value = digits.replace(/(\d{4})(?=\d)/g, '$1 ');
        });

        expiryInput?.addEventListener('input', function (e) {
            const digits = e.target.value.replace(/\D/g, '').slice(0, 4);
            e.target.value = digits.length > 2 ? digits.slice(0, 2) + '/' + digits.slice(2) : digits;
        });

        cvvInput?.addEventListener('input', function (e) {
            e.target.value = e.target.value.replace(/\D/g, '').slice(0, 4);
        });

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        function syncOrderSummary(data) {
            if (typeof data.cart_count !== 'undefined') {
                const countEl = document.getElementById('summary-item-count');
                if (countEl) countEl.textContent = String(data.cart_count);
                window.updateHeaderCartBadge?.(data.cart_count);
            }
            if (data.total_formatted) {
                const subEl = document.getElementById('summary-subtotal');
                const totEl = document.getElementById('summary-total');
                if (subEl) subEl.textContent = data.total_formatted;
                if (totEl) totEl.textContent = data.total_formatted;
            }
        }

        function showEmptyCartState() {
            const cartGrid = document.getElementById('cart-grid');
            if (!cartGrid) return;

            cartGrid.className = 'bg-white rounded-3xl border border-slate-200 p-12 text-center shadow-sm';
            cartGrid.innerHTML = `
                <div class="w-16 h-16 mx-auto rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-slate-900">Your cart is empty</h2>
                <p class="text-sm text-slate-500 mt-1">Browse our products and click Add to Cart to see items here.</p>
                <a class="inline-block mt-6 px-6 py-3 rounded-xl bg-orange-500 text-white font-bold hover:bg-orange-600 transition">
                    Browse Products
                </a>
            `;
            cartGrid.querySelector('a').href = cartGrid.dataset.homeUrl;
        }

        async function updateCartQty(productId, url, qty) {
            const res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ quantity: qty }),
            });

            const data = await res.json();
            if (!res.ok) {
                window.showStoreAlert?.('error', 'Oops!', data.message || 'Could not update quantity.');
                return;
            }

            const inputEl = document.querySelector(`.cart-qty-input[data-product-id="${productId}"]`);
            if (inputEl) inputEl.value = String(data.quantity);
            const itemSubEl = document.getElementById(`cart-subtotal-${productId}`);
            if (itemSubEl) itemSubEl.textContent = data.item_subtotal_formatted;

            syncOrderSummary(data);
        }

        document.querySelectorAll('.cart-qty-step').forEach(btn => {
            btn.addEventListener('click', () => {
                const productId = btn.dataset.productId;
                const inputEl = document.querySelector(`.cart-qty-input[data-product-id="${productId}"]`);
                if (!inputEl) return;
                const max = Number(inputEl.getAttribute('max') || 99);
                const next = Math.min(max, Math.max(1, Number(inputEl.value || 1) + Number(btn.dataset.step)));
                if (next !== Number(inputEl.value)) {
                    updateCartQty(productId, btn.dataset.updateUrl, next);
                }
            });
        });

        document.querySelectorAll('.cart-qty-input').forEach(input => {
            const updateTypedQuantity = () => {
                const max = Number(input.getAttribute('max') || 99);
                const typedValue = Number(input.value);

                if (!Number.isInteger(typedValue) || typedValue < 1) {
                    return;
                }

                const val = Math.min(max, typedValue);
                input.value = String(val);
                updateCartQty(input.dataset.productId, input.dataset.updateUrl, val);
            };

            input.addEventListener('keydown', event => {
                if (event.key === 'ArrowUp' || event.key === 'ArrowDown') {
                    window.requestAnimationFrame(updateTypedQuantity);
                }
            });

            input.addEventListener('input', event => {
                if (event.inputType !== 'insertText' && event.inputType !== 'insertFromPaste') {
                    updateTypedQuantity();
                }
            });
        });

        document.querySelectorAll('.cart-remove-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                let confirmed = true;
                if (typeof Swal !== 'undefined') {
                    const r = await Swal.fire({
                        title: 'Remove Product?',
                        text: `Remove ${btn.dataset.productName} from your cart?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Yes, remove',
                    });
                    confirmed = r.isConfirmed;
                }
                if (!confirmed) return;

                const res = await fetch(btn.dataset.removeUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });
                const data = await res.json();
                if (res.ok) {
                    document.getElementById(`cart-item-row-${btn.dataset.productId}`)?.remove();
                    syncOrderSummary(data);
                    if (data.is_empty) showEmptyCartState();
                    window.showStoreAlert?.('success', 'Removed!', data.message);
                }
            });
        });

        document.getElementById('clear-cart-btn')?.addEventListener('click', async (e) => {
            const btn = e.currentTarget;
            let confirmed = true;
            if (typeof Swal !== 'undefined') {
                const r = await Swal.fire({
                    title: 'Clear Entire Cart?',
                    text: 'All products in your cart will be removed.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, clear all',
                });
                confirmed = r.isConfirmed;
            }
            if (!confirmed) return;

            const res = await fetch(btn.dataset.clearUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });
            if (res.ok) {
                const data = await res.json();
                syncOrderSummary(data);
                showEmptyCartState();
            }
        });
    })();
</script>
@endpush
