@extends('layouts.app')

@section('title', 'Shopping Cart - EcommShop')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Your Shopping Cart</h1>
            <p class="text-sm text-slate-500 mt-1">Review your selected products and place your order.</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-indigo-600 hover:underline">
            &larr; Continue Shopping
        </a>
    </div>

    @if(empty($cartItems))
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center shadow-sm">
            <div class="w-16 h-16 mx-auto rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-slate-900">Your cart is empty</h2>
            <p class="text-sm text-slate-500 mt-1">Browse our products and click Add to Cart to see items here.</p>
            <a href="{{ route('home') }}" class="inline-block mt-6 px-6 py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">
                Browse Products
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items List -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($cartItems as $item)
                    @php $product = $item['product']; @endphp
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center gap-5 shadow-sm">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                             class="w-24 h-24 rounded-xl object-cover bg-slate-100 shrink-0">

                        <div class="flex-1 min-w-0">
                            @if($product->category)
                                <span class="text-xs font-semibold text-indigo-600">{{ $product->category->name }}</span>
                            @endif
                            <h3 class="text-lg font-bold text-slate-900 truncate">
                                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-indigo-600">{{ $product->name }}</a>
                            </h3>
                            <p class="text-sm text-slate-500 mt-0.5">Unit Price: ₹{{ number_format($product->price, 2) }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <form action="{{ route('cart.update', $product) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ max(1, $product->stock) }}"
                                       class="w-16 px-2.5 py-1.5 rounded-lg border border-slate-300 text-center text-sm font-semibold">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700">
                                    Update
                                </button>
                            </form>

                            <div class="text-right min-w-[90px]">
                                <span class="text-xs text-slate-400 block">Subtotal</span>
                                <span class="font-extrabold text-slate-900">₹{{ number_format($item['subtotal'], 2) }}</span>
                            </div>

                            <form action="{{ route('cart.remove', $product) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg text-red-500 hover:bg-red-50" title="Remove">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach

                <div class="flex justify-end">
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">
                            Clear Cart
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary & Buy Section -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm h-fit space-y-6">
                <h2 class="text-xl font-extrabold text-slate-900">Order Summary</h2>

                <div class="space-y-2 text-sm border-b border-slate-100 pb-4">
                    <div class="flex justify-between text-slate-600">
                        <span>Items ({{ collect($cartItems)->sum('quantity') }})</span>
                        <span>₹{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Shipping</span>
                        <span class="text-emerald-600 font-semibold">Free</span>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-base font-bold text-slate-900">Total Amount</span>
                    <span class="text-2xl font-extrabold text-indigo-600">₹{{ number_format($total, 2) }}</span>
                </div>

                @auth
                    <!-- Logged-in user can buy -->
                    <form action="{{ route('checkout.buy') }}" method="POST" class="space-y-4 pt-2 border-t border-slate-100">
                        @csrf
                        <div>
                            <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Phone Number</label>
                            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="e.g. 9876543210"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                        <div>
                            <label for="shipping_address" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Shipping Address</label>
                            <textarea id="shipping_address" name="shipping_address" rows="3" required placeholder="House/Flat No, Street, City, Pincode"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('shipping_address') }}</textarea>
                        </div>

                        <!-- Bank Card Details -->
                        <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Bank Card Details</span>
                                <span class="text-[11px] font-semibold text-indigo-600">Secure Payment</span>
                            </div>

                            <div>
                                <label for="bank_name" class="block text-xs font-semibold text-slate-600 mb-1">Bank Name</label>
                                <input id="bank_name" type="text" name="bank_name" value="{{ old('bank_name') }}" required placeholder="e.g. HDFC Bank / SBI / ICICI"
                                       class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>

                            <div>
                                <label for="card_holder" class="block text-xs font-semibold text-slate-600 mb-1">Cardholder Name</label>
                                <input id="card_holder" type="text" name="card_holder" value="{{ old('card_holder', auth()->user()->name) }}" required placeholder="Name on card"
                                       class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>

                            <div>
                                <label for="card_number" class="block text-xs font-semibold text-slate-600 mb-1">Card Number (16 digits)</label>
                                <input id="card_number" type="text" name="card_number" inputmode="numeric" maxlength="19" required
                                       placeholder="1234 5678 9012 3456" autocomplete="cc-number"
                                       class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm tracking-wider focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="card_expiry" class="block text-xs font-semibold text-slate-600 mb-1">Expiry (MM/YY)</label>
                                    <input id="card_expiry" type="text" name="card_expiry" value="{{ old('card_expiry') }}" inputmode="numeric" maxlength="5" required
                                           placeholder="08/28" autocomplete="cc-exp"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                                </div>
                                <div>
                                    <label for="card_cvv" class="block text-xs font-semibold text-slate-600 mb-1">CVV</label>
                                    <input id="card_cvv" type="password" name="card_cvv" inputmode="numeric" maxlength="4" required
                                           placeholder="123" autocomplete="cc-csc"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold shadow-sm transition">
                            Pay &amp; Place Order
                        </button>
                    </form>
                @else
                    <!-- Guest must login first before buying -->
                    <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 space-y-3">
                        <p class="text-sm font-bold text-amber-900">Login Required Before Buying</p>
                        <p class="text-xs text-amber-800">
                            Please sign in (or create an account) first to place your order. Your cart items will stay saved!
                        </p>
                        <div class="flex flex-col gap-2 pt-1">
                            <a href="{{ route('login', ['redirect' => route('cart.index')]) }}"
                               class="w-full text-center py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm transition">
                                Login to Buy
                            </a>
                            <a href="{{ route('register') }}"
                               class="w-full text-center py-2.5 rounded-xl bg-white border border-amber-300 text-amber-900 font-semibold text-sm hover:bg-amber-100 transition">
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
    })();
</script>
@endpush
