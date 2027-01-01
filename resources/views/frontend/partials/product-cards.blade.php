@if($products->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
        <p class="text-lg font-semibold text-slate-700">No products found.</p>
        <p class="text-sm text-slate-500 mt-1">Try clearing filters or add products in the Admin Panel.</p>
        <a href="{{ route('home') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-orange-500 text-white text-sm font-semibold hover:bg-orange-600 transition">
            Reset Filters
        </a>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach($products as $product)
            <div class="group bg-white rounded-2xl border border-slate-200 hover:border-blue-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col">
                <a href="{{ route('products.show', $product->slug) }}" class="relative block w-full h-[220px] bg-slate-100 overflow-hidden shrink-0">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                         class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-300">
                    @if($product->category)
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold bg-blue-50/95 text-blue-700 border border-blue-200/70 shadow-sm backdrop-blur">
                            {{ $product->category->name }}
                        </span>
                    @endif
                    @if($product->stock <= 0)
                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-bold bg-red-600 text-white">
                            Out of Stock
                        </span>
                    @endif
                </a>

                <div class="p-4 flex-1 flex flex-col">
                    <a href="{{ route('products.show', $product->slug) }}" class="text-[16px] leading-[24px] h-[24px] font-bold text-slate-900 hover:text-blue-600 transition line-clamp-1">
                        {{ $product->name }}
                    </a>
                    <p class="text-[13px] leading-[20px] h-[40px] text-slate-500 mt-1.5 line-clamp-2 overflow-hidden">
                        {{ trim(strip_tags($product->description ?? '')) ?: 'High-quality product available for immediate delivery.' }}
                    </p>

                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-[11px] leading-[14px] text-slate-400 block">Price</span>
                            <span class="text-[18px] leading-[24px] font-extrabold text-blue-700 whitespace-nowrap block">₹{{ number_format($product->price, 2) }}</span>
                        </div>

                        <form action="{{ route('cart.add', $product) }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit"
                                    @disabled($product->stock <= 0)
                                    class="w-[126px] h-[40px] inline-flex items-center justify-center gap-1.5 rounded-xl text-[13px] leading-none font-bold text-white whitespace-nowrap transition shadow-sm {{ $product->stock > 0 ? 'bg-orange-500 hover:bg-orange-600' : 'bg-slate-300 cursor-not-allowed' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17"/>
                                </svg>
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
