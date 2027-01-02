@extends('layouts.app')

@section('title', $product->name . ' - GAP Publications House')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
    <nav class="text-xs sm:text-sm text-slate-500 mb-5 sm:mb-6 flex flex-wrap items-center gap-1.5 sm:gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-600 font-medium transition">Home</a>
        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        @if($product->category)
            <a href="{{ route('categories.show', $product->category->slug) }}" class="hover:text-blue-600 font-medium transition">{{ $product->category->name }}</a>
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        @endif
        <span class="text-blue-950 font-semibold truncate max-w-[220px] sm:max-w-none">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm grid grid-cols-1 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-5 p-4 sm:p-6 lg:p-8 lg:sticky lg:top-24 lg:self-start">
            <div id="product-image-trigger"
                 class="relative w-full h-[240px] sm:h-[340px] md:h-[400px] lg:h-[480px] rounded-2xl bg-slate-100 border border-slate-200/80 overflow-hidden group cursor-zoom-in shadow-sm">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                     class="w-full h-full object-cover object-center">

                @if($product->category)
                    <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full text-xs font-bold bg-white/95 text-blue-700 border border-blue-200 shadow-sm backdrop-blur">
                        {{ $product->category->name }}
                    </span>
                @endif

                <span class="absolute bottom-3.5 right-3.5 px-3 py-1.5 rounded-xl bg-slate-900/70 text-white text-[11px] font-semibold backdrop-blur inline-flex items-center gap-1.5 opacity-90 group-hover:opacity-100 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 8v6m-3-3h6"/>
                    </svg>
                    Zoom
                </span>
            </div>
        </div>

        <div class="lg:col-span-7 p-5 sm:p-8 lg:p-10 flex flex-col justify-between space-y-6 min-w-0">
            <div class="space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($product->category)
                            <a href="{{ route('categories.show', $product->category->slug) }}"
                               class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/80 hover:bg-orange-50 hover:text-orange-600 hover:border-orange-200 transition">
                                {{ $product->category->name }}
                            </a>
                        @endif
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">
                            SKU: GAP-{{ str_pad((string) $product->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    @if($product->stock > 5)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            In Stock ({{ $product->stock }} available)
                        </span>
                    @elseif($product->stock > 0)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-orange-50 text-orange-700 border border-orange-200">
                            <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                            Only {{ $product->stock }} left!
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                            <span class="w-2 h-2 rounded-full bg-red-500"></span>
                            Out of Stock
                        </span>
                    @endif
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-blue-950 leading-tight break-words">{{ $product->name }}</h1>
                </div>

                <div class="rounded-2xl bg-gradient-to-r from-blue-50 via-blue-50/60 to-orange-50/60 border border-blue-100 p-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">Offer Price</span>
                        <div class="flex flex-wrap items-baseline gap-x-2.5 gap-y-1">
                            <span class="text-2xl sm:text-3xl font-extrabold text-blue-700">₹{{ number_format($product->price, 2) }}</span>
                            <span class="text-xs font-semibold text-emerald-600">Inclusive of all taxes</span>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-white text-orange-600 border border-orange-200 shadow-sm">
                        Free Delivery
                    </span>
                </div>

                <form id="detail-add-to-cart-form" action="{{ route('cart.add', $product) }}" method="POST" class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5 space-y-4">
                    @csrf
                    <input type="hidden" name="mode" value="set">

                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <label for="quantity" class="text-sm font-bold text-slate-700">Quantity</label>
                            <div class="inline-flex items-center rounded-xl border border-slate-300 bg-white overflow-hidden shadow-sm">
                                <button type="button" id="detail-qty-minus" aria-label="Decrease quantity"
                                        @disabled($product->stock <= 0)
                                        class="w-10 h-10 flex items-center justify-center text-slate-600 hover:bg-blue-50 hover:text-blue-600 disabled:opacity-40 disabled:cursor-not-allowed font-bold text-lg transition">
                                    &minus;
                                </button>
                                <input id="quantity" type="number" name="quantity" value="{{ $initialQuantity ?? 1 }}" min="1" max="{{ max(1, $product->stock) }}"
                                       inputmode="numeric"
                                       @disabled($product->stock <= 0)
                                       class="w-14 h-10 text-center font-extrabold text-slate-900 text-sm border-x border-slate-200 focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                <button type="button" id="detail-qty-plus" aria-label="Increase quantity"
                                        @disabled($product->stock <= 0)
                                        class="w-10 h-10 flex items-center justify-center text-slate-600 hover:bg-orange-50 hover:text-orange-600 disabled:opacity-40 disabled:cursor-not-allowed font-bold text-lg transition">
                                    &plus;
                                </button>
                            </div>
                        </div>

                        @if($product->stock > 0)
                            <div class="text-right">
                                <span class="text-xs text-slate-500 block">Subtotal (<span id="detail-qty-count">{{ $initialQuantity ?? 1 }}</span> <span id="detail-qty-unit">{{ ($initialQuantity ?? 1) > 1 ? 'items' : 'item' }}</span>)</span>
                                <span id="detail-live-total"
                                      data-unit-price="{{ (float) $product->price }}"
                                      class="text-lg sm:text-xl font-extrabold text-orange-600 whitespace-nowrap">
                                    ₹{{ number_format((float) $product->price * ($initialQuantity ?? 1), 2) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button id="detail-add-to-cart" type="submit"
                                @disabled($product->stock <= 0)
                                class="w-full sm:flex-1 h-[46px] px-6 rounded-xl font-bold text-sm sm:text-base text-white shadow-sm transition inline-flex items-center justify-center gap-2 {{ $product->stock > 0 ? 'bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700' : 'bg-slate-300 cursor-not-allowed' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17"/>
                            </svg>
                            <span id="detail-add-to-cart-label">Add to Cart</span>
                        </button>
                        <a id="detail-view-cart" href="{{ route('cart.index') }}"
                           class="hidden w-full sm:w-auto h-[46px] px-6 rounded-xl border border-blue-200 bg-white font-semibold text-sm sm:text-base text-blue-700 hover:bg-blue-50 transition items-center justify-center whitespace-nowrap">
                            View Cart
                        </a>
                        <a href="{{ route('home') }}"
                           class="w-full sm:w-auto h-[46px] px-6 rounded-xl border border-blue-200 bg-white font-semibold text-sm sm:text-base text-blue-700 hover:bg-blue-50 transition inline-flex items-center justify-center whitespace-nowrap">
                            Continue Shopping
                        </a>
                    </div>
                    <p id="detail-cart-feedback" class="hidden text-sm font-semibold text-emerald-700" role="status" aria-live="polite"></p>
                </form>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    <div class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                        <span class="text-xs font-semibold text-slate-700 leading-tight">100% Genuine</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </span>
                        <span class="text-xs font-semibold text-slate-700 leading-tight">Fast Dispatch</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <span class="text-xs font-semibold text-slate-700 leading-tight">Secure Payment</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </span>
                        <span class="text-xs font-semibold text-slate-700 leading-tight">Free Shipping</span>
                    </div>
                </div>

                <div class="pt-2 border-t border-slate-100">
                    <div class="flex items-center gap-2 border-b border-slate-200 mb-4">
                        <button type="button" data-tab="desc"
                                class="detail-tab-btn px-4 py-2.5 text-sm font-bold border-b-2 border-orange-500 text-blue-950 transition">
                            Description
                        </button>
                        <button type="button" data-tab="specs"
                                class="detail-tab-btn px-4 py-2.5 text-sm font-semibold border-b-2 border-transparent text-slate-500 hover:text-blue-700 transition">
                            Specifications
                        </button>
                    </div>

                    <div id="detail-tab-desc" class="detail-tab-panel">
                        <div id="detail-desc-wrap" class="relative overflow-hidden transition-all duration-300 max-h-[108px]">
                            <div id="detail-desc-content"
                                 class="text-sm sm:text-base text-slate-600 leading-relaxed space-y-2 break-words overflow-x-auto [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_h2]:text-xl [&_h2]:font-bold [&_h3]:text-lg [&_h3]:font-bold [&_a]:text-blue-600 [&_a]:underline [&_table]:w-full [&_table]:border-collapse">
                                @if($product->description)
                                    {!! $product->description !!}
                                @else
                                    <p>Crafted with high attention to quality and everyday durability.</p>
                                @endif
                            </div>
                            <div id="detail-desc-fade"
                                 class="hidden pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-white via-white/85 to-transparent"></div>
                        </div>
                        <button type="button" id="detail-read-more-btn" aria-expanded="false"
                                class="hidden mt-2.5 inline-flex items-center gap-1.5 text-sm font-bold text-orange-600 hover:text-blue-700 transition">
                            <span id="detail-read-more-label">Read More</span>
                            <svg id="detail-read-more-icon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>

                    <div id="detail-tab-specs" class="detail-tab-panel hidden">
                        <dl class="divide-y divide-slate-100 text-sm rounded-2xl border border-slate-200 bg-slate-50/50 overflow-hidden">
                            <div class="px-4 py-3 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-2">
                                <dt class="font-semibold text-slate-500">Product Name</dt>
                                <dd class="sm:col-span-2 font-bold text-slate-900 break-words">{{ $product->name }}</dd>
                            </div>
                            <div class="px-4 py-3 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-2">
                                <dt class="font-semibold text-slate-500">Category</dt>
                                <dd class="sm:col-span-2 font-semibold text-blue-700">{{ $product->category?->name ?? 'General' }}</dd>
                            </div>
                            <div class="px-4 py-3 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-2">
                                <dt class="font-semibold text-slate-500">SKU Code</dt>
                                <dd class="sm:col-span-2 font-mono text-slate-700">GAP-{{ str_pad((string) $product->id, 4, '0', STR_PAD_LEFT) }}</dd>
                            </div>
                            <div class="px-4 py-3 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-2">
                                <dt class="font-semibold text-slate-500">Availability</dt>
                                <dd class="sm:col-span-2 font-semibold {{ $product->stock > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $product->stock > 0 ? "In Stock ({$product->stock} units)" : 'Out of Stock' }}
                                </dd>
                            </div>
                            <div class="px-4 py-3 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-2">
                                <dt class="font-semibold text-slate-500">Shipping</dt>
                                <dd class="sm:col-span-2 font-semibold text-slate-800">Free Standard Delivery</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="product-zoom-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
        <button type="button" id="close-zoom-modal" aria-label="Close zoom"
                class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white text-2xl font-bold flex items-center justify-center transition">&times;</button>
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="max-w-full max-h-[88vh] rounded-2xl shadow-2xl object-contain bg-white p-2">
    </div>

    @if($relatedProducts->isNotEmpty())
        <div class="mt-10 sm:mt-14">
            <h2 class="text-xl sm:text-2xl font-extrabold text-blue-950 mb-5 sm:mb-6">Related Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($relatedProducts as $related)
                    <div class="group bg-white rounded-2xl border border-slate-200 hover:border-blue-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                        <a href="{{ route('categories.products.show', ['category' => $related->category->slug, 'product' => $related->slug]) }}" class="block w-full h-[220px] bg-slate-100 overflow-hidden shrink-0">
                            <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-300">
                        </a>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <a href="{{ route('categories.products.show', ['category' => $related->category->slug, 'product' => $related->slug]) }}" class="text-[16px] leading-[24px] h-[24px] font-bold text-slate-900 hover:text-blue-600 line-clamp-1">
                                {{ $related->name }}
                            </a>
                            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                <span class="text-[18px] leading-[24px] font-extrabold text-blue-700 whitespace-nowrap">₹{{ number_format($related->price, 2) }}</span>
                                <form action="{{ route('cart.add', $related) }}" method="POST" class="shrink-0">
                                    @csrf
                                    <button type="submit"
                                            @disabled($related->stock <= 0)
                                            class="w-[118px] h-[38px] rounded-xl text-xs font-bold text-white inline-flex items-center justify-center whitespace-nowrap transition {{ $related->stock > 0 ? 'bg-orange-500 hover:bg-orange-600' : 'bg-slate-300 cursor-not-allowed' }}">
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const qtyInput = document.getElementById('quantity');
        const minusBtn = document.getElementById('detail-qty-minus');
        const plusBtn = document.getElementById('detail-qty-plus');
        const liveTotalEl = document.getElementById('detail-live-total');
        const qtyCountEl = document.getElementById('detail-qty-count');
        const qtyUnitEl = document.getElementById('detail-qty-unit');
        const addForm = document.getElementById('detail-add-to-cart-form');
        const addButton = document.getElementById('detail-add-to-cart');
        const addButtonLabel = document.getElementById('detail-add-to-cart-label');
        const viewCartLink = document.getElementById('detail-view-cart');
        const cartFeedback = document.getElementById('detail-cart-feedback');
        if (!qtyInput || !minusBtn || !plusBtn) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const syncUrl = @json(route('cart.sync-quantity', $product));
        const min = Number(qtyInput.getAttribute('min') || 1);
        const max = Number(qtyInput.getAttribute('max') || 99);
        const isOutOfStock = qtyInput.disabled;
        const unitPrice = Number(liveTotalEl?.dataset.unitPrice || 0);
        let syncTimer = null;

        addForm?.addEventListener('submit', async event => {
            event.preventDefault();
            if (!addButton || addButton.disabled || isOutOfStock) return;

            addButton.disabled = true;
            addButtonLabel.textContent = 'Adding...';
            cartFeedback?.classList.add('hidden');

            try {
                const response = await fetch(addForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: new FormData(addForm),
                });
                const data = await response.json();
                if (!response.ok) {
                    throw new Error(data.message || 'Could not add this product to your cart.');
                }

                addButtonLabel.textContent = 'Added to Cart';
                viewCartLink?.classList.remove('hidden');
                viewCartLink?.classList.add('inline-flex');
                if (cartFeedback) {
                    cartFeedback.textContent = `${data.quantity} item${data.quantity === 1 ? '' : 's'} in your cart.`;
                    cartFeedback.classList.remove('hidden');
                }
                window.updateHeaderCartBadge?.(data.cart_count);
            } catch (error) {
                addButtonLabel.textContent = 'Add to Cart';
                window.showStoreAlert?.(
                    'error',
                    'Could not add to cart',
                    error.message || 'Please try again.'
                );
            } finally {
                addButton.disabled = false;
            }
        });

        async function persistQuantityToDb(qty) {
            if (isOutOfStock) return;
            try {
                const res = await fetch(syncUrl, {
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
                    throw new Error(data.message || 'Could not update quantity.');
                }
                if (typeof data.quantity !== 'undefined') {
                    qtyInput.value = String(data.quantity);
                }
                if (data.total_formatted && liveTotalEl) {
                    liveTotalEl.textContent = data.total_formatted;
                }
                window.updateHeaderCartBadge?.(data.cart_count);
            } catch (error) {
                window.showStoreAlert?.(
                    'error',
                    'Could not update quantity',
                    error.message || 'Please try again.'
                );
            }
        }

        function syncQuantityState(val, shouldPersist = true) {
            const clamped = Math.min(max, Math.max(min, Math.floor(Number(val) || min)));
            qtyInput.value = String(clamped);

            minusBtn.disabled = isOutOfStock || clamped <= min;
            plusBtn.disabled = isOutOfStock || clamped >= max;

            if (liveTotalEl && unitPrice > 0) {
                const total = unitPrice * clamped;
                liveTotalEl.textContent = '₹' + total.toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });
            }
            if (qtyCountEl) {
                qtyCountEl.textContent = String(clamped);
            }
            if (qtyUnitEl) {
                qtyUnitEl.textContent = clamped > 1 ? 'items' : 'item';
            }

            if (shouldPersist && !isOutOfStock) {
                clearTimeout(syncTimer);
                syncTimer = setTimeout(() => persistQuantityToDb(clamped), 150);
            }
        }

        minusBtn.addEventListener('click', () => {
            syncQuantityState(Number(qtyInput.value || min) - 1, true);
        });

        plusBtn.addEventListener('click', () => {
            syncQuantityState(Number(qtyInput.value || min) + 1, true);
        });

        qtyInput.addEventListener('input', () => {
            const raw = qtyInput.value.trim();
            if (raw === '') return;
            syncQuantityState(raw, true);
        });

        qtyInput.addEventListener('change', () => {
            syncQuantityState(qtyInput.value, true);
        });

        syncQuantityState(qtyInput.value, false);

        const tabBtns = Array.from(document.querySelectorAll('.detail-tab-btn'));
        const tabPanels = Array.from(document.querySelectorAll('.detail-tab-panel'));
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.tab;
                tabBtns.forEach(b => {
                    const active = b.dataset.tab === target;
                    b.classList.toggle('border-orange-500', active);
                    b.classList.toggle('text-blue-950', active);
                    b.classList.toggle('font-bold', active);
                    b.classList.toggle('border-transparent', !active);
                    b.classList.toggle('text-slate-500', !active);
                    b.classList.toggle('font-semibold', !active);
                });
                tabPanels.forEach(p => {
                    p.classList.toggle('hidden', p.id !== `detail-tab-${target}`);
                });
                if (target === 'desc') {
                    updateDescriptionState();
                }
            });
        });

        const descTab = document.getElementById('detail-tab-desc');
        const descWrap = document.getElementById('detail-desc-wrap');
        const descContent = document.getElementById('detail-desc-content');
        const descFade = document.getElementById('detail-desc-fade');
        const readMoreBtn = document.getElementById('detail-read-more-btn');
        const readMoreLabel = document.getElementById('detail-read-more-label');
        const readMoreIcon = document.getElementById('detail-read-more-icon');
        const COLLAPSED_DESC_HEIGHT = 108;
        let isDescExpanded = false;

        function updateDescriptionState() {
            if (!descTab || !descWrap || !descContent || !readMoreBtn || descTab.classList.contains('hidden')) {
                return;
            }
            const fullHeight = descContent.scrollHeight;
            const isLong = fullHeight > COLLAPSED_DESC_HEIGHT + 8;

            if (!isLong) {
                descWrap.style.maxHeight = 'none';
                descFade?.classList.add('hidden');
                readMoreBtn.classList.add('hidden');
                return;
            }

            readMoreBtn.classList.remove('hidden');
            if (isDescExpanded) {
                descWrap.style.maxHeight = fullHeight + 'px';
                descFade?.classList.add('hidden');
                readMoreBtn.setAttribute('aria-expanded', 'true');
                if (readMoreLabel) readMoreLabel.textContent = 'Read Less';
                readMoreIcon?.classList.add('rotate-180');
            } else {
                descWrap.style.maxHeight = COLLAPSED_DESC_HEIGHT + 'px';
                descFade?.classList.remove('hidden');
                readMoreBtn.setAttribute('aria-expanded', 'false');
                if (readMoreLabel) readMoreLabel.textContent = 'Read More';
                readMoreIcon?.classList.remove('rotate-180');
            }
        }

        readMoreBtn?.addEventListener('click', () => {
            isDescExpanded = !isDescExpanded;
            updateDescriptionState();
        });

        updateDescriptionState();
        window.addEventListener('load', updateDescriptionState);
        window.addEventListener('resize', updateDescriptionState);

        const zoomTrigger = document.getElementById('product-image-trigger');
        const zoomModal = document.getElementById('product-zoom-modal');
        const closeZoom = document.getElementById('close-zoom-modal');
        zoomTrigger?.addEventListener('click', () => {
            zoomModal?.classList.remove('hidden');
            zoomModal?.classList.add('flex');
        });
        function hideZoom() {
            zoomModal?.classList.add('hidden');
            zoomModal?.classList.remove('flex');
        }
        closeZoom?.addEventListener('click', hideZoom);
        zoomModal?.addEventListener('click', (e) => {
            if (e.target === zoomModal) hideZoom();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') hideZoom();
        });
    })();
</script>
@endpush
