@if($products->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
        <p class="text-lg font-semibold text-slate-700">No products found.</p>
        <p class="text-sm text-slate-500 mt-1">Try clearing filters or add products in the Admin Panel.</p>
        <a href="{{ route('home') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-orange-500 text-white text-sm font-semibold hover:bg-orange-600 transition">
            Reset Filters
        </a>
    </div>
@else
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3 xl:grid-cols-4">
        @foreach($products as $product)
            <div class="group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl">
                <a href="{{ route('categories.products.show', ['category' => $product->category->slug, 'product' => $product->slug]) }}" class="relative block aspect-[4/3] w-full overflow-hidden bg-slate-100">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                         loading="lazy" decoding="async"
                         class="h-full w-full object-cover object-center transition duration-500 group-hover:scale-105">
                    @if($product->category)
                        <span class="absolute left-3 top-3 rounded-full border border-white/70 bg-white/90 px-3 py-1 text-[11px] font-bold text-blue-800 shadow-sm backdrop-blur">
                            {{ $product->category->name }}
                        </span>
                    @endif
                    @if($product->stock <= 0)
                        <span class="absolute right-3 top-3 rounded-full bg-red-600 px-3 py-1 text-[11px] font-bold text-white shadow-sm">
                            Out of Stock
                        </span>
                    @endif
                    <span class="absolute bottom-3 right-3 flex h-9 w-9 translate-y-2 items-center justify-center rounded-full bg-white text-blue-900 opacity-0 shadow-lg transition duration-300 group-hover:translate-y-0 group-hover:opacity-100" aria-hidden="true">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M7 7h10v10"/>
                        </svg>
                    </span>
                </a>

                <div class="flex flex-1 flex-col p-4 sm:p-5">
                    <a href="{{ route('categories.products.show', ['category' => $product->category->slug, 'product' => $product->slug]) }}" class="line-clamp-1 text-base font-bold leading-6 text-slate-900 transition hover:text-blue-600">
                        {{ $product->name }}
                    </a>
                    <p class="mt-1.5 line-clamp-2 min-h-10 overflow-hidden text-[13px] leading-5 text-slate-500">
                        {{ trim(strip_tags($product->description ?? '')) ?: 'High-quality product available for immediate delivery.' }}
                    </p>

                    <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-100 pt-3.5">
                        <div class="min-w-0">
                            <span class="block text-[11px] leading-[14px] text-slate-400">Price</span>
                            <span class="block whitespace-nowrap text-lg font-extrabold leading-6 text-blue-700">₹{{ number_format($product->price, 2) }}</span>
                        </div>

                        <form action="{{ route('cart.add', $product) }}" method="POST" class="shrink-0" data-ajax-cart-form>
                            @csrf
                            <button type="submit"
                                    @disabled($product->stock <= 0)
                                    class="inline-flex min-h-10 items-center justify-center gap-1.5 rounded-xl px-3 text-[13px] font-bold text-white shadow-sm transition {{ $product->stock > 0 ? 'bg-orange-500 hover:bg-orange-600 hover:shadow-md' : 'cursor-not-allowed bg-slate-300' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17"/>
                                </svg>
                                <span data-add-cart-label>Add to Cart</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
