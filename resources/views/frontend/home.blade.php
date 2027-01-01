@extends('layouts.app')

@section('title', 'Home - EcommShop')

@section('content')
<!-- Hero Slider Section (Directly Below Upper Header) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
    <div id="hero-slider" class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-900 via-indigo-800 to-violet-800 text-white shadow-xl">
        <div id="slider-track" class="flex transition-transform duration-500 ease-out">
            @forelse($sliderProducts as $index => $slideProduct)
                <div class="w-full shrink-0 grid grid-cols-1 md:grid-cols-2 items-center gap-8 p-8 sm:p-12 lg:p-16">
                    <div class="space-y-5">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/15 text-indigo-100">
                            {{ $slideProduct->category?->name ?? 'Featured' }}
                        </span>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
                            {{ $slideProduct->name }}
                        </h1>
                        <p class="text-indigo-100 text-sm sm:text-base max-w-lg line-clamp-3">
                            {{ $slideProduct->description ?: 'Discover our latest collection crafted for everyday quality and style.' }}
                        </p>
                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            <span class="text-2xl sm:text-3xl font-extrabold text-amber-300">
                                ₹{{ number_format($slideProduct->price, 2) }}
                            </span>
                            <form action="{{ route('cart.add', $slideProduct) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-6 py-3 rounded-xl bg-white text-indigo-900 font-bold hover:bg-amber-300 hover:text-slate-900 transition shadow-md">
                                    Add to Cart &amp; Buy
                                </button>
                            </form>
                            <a href="{{ route('products.show', $slideProduct->slug) }}" class="px-5 py-3 rounded-xl border border-white/30 text-white font-semibold hover:bg-white/10 transition">
                                View Details
                            </a>
                        </div>
                    </div>
                    <div class="flex justify-center">
                        <div class="w-full max-w-md aspect-[4/3] rounded-2xl bg-white/10 backdrop-blur p-4 flex items-center justify-center overflow-hidden shadow-inner">
                            <img src="{{ $slideProduct->image_url }}" alt="{{ $slideProduct->name }}" class="w-full h-full object-contain rounded-xl">
                        </div>
                    </div>
                </div>
            @empty
                <div class="w-full shrink-0 p-12 sm:p-16 text-center space-y-4">
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/15">New Arrivals</span>
                    <h1 class="text-3xl sm:text-5xl font-extrabold">Welcome to EcommShop</h1>
                    <p class="text-indigo-100 max-w-xl mx-auto">Add categories and products from the Admin Panel to showcase them right here in the slider and product grid.</p>
                </div>
            @endforelse
        </div>

        @if($sliderProducts->count() > 1)
            <!-- Prev / Next Buttons -->
            <button type="button" id="slider-prev" aria-label="Previous slide"
                    class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center backdrop-blur transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button type="button" id="slider-next" aria-label="Next slide"
                    class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center backdrop-blur transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <!-- Dots -->
            <div id="slider-dots" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2">
                @foreach($sliderProducts as $index => $slideProduct)
                    <button type="button" data-slide="{{ $index }}"
                            class="slider-dot h-2.5 rounded-full transition-all {{ $index === 0 ? 'w-7 bg-white' : 'w-2.5 bg-white/40' }}"
                            aria-label="Go to slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Category Filter & Product Detail Cards Section -->
<section id="products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Featured Products</h2>
            <p class="text-sm text-slate-500 mt-1">Click a product card's Add to Cart button to view it in your cart and proceed to buy.</p>
        </div>

        <!-- Mobile Search -->
        <form action="{{ route('home') }}" method="GET" class="md:hidden">
            @if($activeCategorySlug)
                <input type="hidden" name="category" value="{{ $activeCategorySlug }}">
            @endif
            <input type="text" name="search" value="{{ $search }}" placeholder="Search products..."
                   class="w-full px-4 py-2 text-sm rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </form>
    </div>

    <!-- Category Pills -->
    <div class="flex flex-wrap items-center gap-2 mb-8">
        <a href="{{ route('home', $search ? ['search' => $search] : []) }}"
           class="px-4 py-2 rounded-full text-sm font-semibold transition {{ ! $activeCategorySlug ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}">
            All Categories
        </a>
        @foreach($categories as $category)
            <a href="{{ route('home', array_filter(['category' => $category->slug, 'search' => $search])) }}"
               class="px-4 py-2 rounded-full text-sm font-semibold transition {{ $activeCategorySlug === $category->slug ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}">
                {{ $category->name }}
                <span class="ml-1 text-xs opacity-75">({{ $category->products_count }})</span>
            </a>
        @endforeach
    </div>

    <!-- Product Detail Cards Grid -->
    @if($products->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <p class="text-lg font-semibold text-slate-700">No products found.</p>
            <p class="text-sm text-slate-500 mt-1">Try clearing filters or add products in the Admin Panel.</p>
            <a href="{{ route('home') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                Reset Filters
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col">
                    <!-- Product Image -->
                    <a href="{{ route('products.show', $product->slug) }}" class="relative block aspect-[4/3] bg-slate-100 overflow-hidden">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @if($product->category)
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold bg-white/90 text-indigo-700 shadow-sm backdrop-blur">
                                {{ $product->category->name }}
                            </span>
                        @endif
                        @if($product->stock <= 0)
                            <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-bold bg-red-600 text-white">
                                Out of Stock
                            </span>
                        @endif
                    </a>

                    <!-- Product Details -->
                    <div class="p-5 flex-1 flex flex-col">
                        <a href="{{ route('products.show', $product->slug) }}" class="text-lg font-bold text-slate-900 hover:text-indigo-600 transition line-clamp-1">
                            {{ $product->name }}
                        </a>
                        <p class="text-sm text-slate-500 mt-2 line-clamp-2 flex-1">
                            {{ $product->description ?: 'High-quality product available for immediate delivery.' }}
                        </p>

                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                            <div>
                                <span class="text-xs text-slate-400 block">Price</span>
                                <span class="text-xl font-extrabold text-slate-900">₹{{ number_format($product->price, 2) }}</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('products.show', $product->slug) }}"
                                   class="px-3 py-2.5 rounded-xl border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
                                    Details
                                </a>

                                <form action="{{ route('cart.add', $product) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            @disabled($product->stock <= 0)
                                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-bold text-white transition shadow-sm {{ $product->stock > 0 ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-slate-300 cursor-not-allowed' }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17"/>
                                        </svg>
                                        <span>Add to Cart</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            @include('partials.pagination', ['paginator' => $products])
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const track = document.getElementById('slider-track');
        if (!track) return;

        const slides = track.children.length;
        if (slides <= 1) return;

        let current = 0;
        const dots = document.querySelectorAll('.slider-dot');
        const prevBtn = document.getElementById('slider-prev');
        const nextBtn = document.getElementById('slider-next');

        function goToSlide(index) {
            current = (index + slides) % slides;
            track.style.transform = `translateX(-${current * 100}%)`;
            dots.forEach((dot, i) => {
                dot.classList.toggle('w-7', i === current);
                dot.classList.toggle('bg-white', i === current);
                dot.classList.toggle('w-2.5', i !== current);
                dot.classList.toggle('bg-white/40', i !== current);
            });
        }

        prevBtn?.addEventListener('click', () => goToSlide(current - 1));
        nextBtn?.addEventListener('click', () => goToSlide(current + 1));
        dots.forEach(dot => {
            dot.addEventListener('click', () => goToSlide(Number(dot.dataset.slide)));
        });

        const sliderEl = document.getElementById('hero-slider');
        let autoSlideTimer = setInterval(() => goToSlide(current + 1), 4500);

        sliderEl?.addEventListener('mouseenter', () => clearInterval(autoSlideTimer));
        sliderEl?.addEventListener('mouseleave', () => {
            clearInterval(autoSlideTimer);
            autoSlideTimer = setInterval(() => goToSlide(current + 1), 4500);
        });
    })();
</script>
@endpush
