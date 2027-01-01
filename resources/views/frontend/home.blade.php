@extends('layouts.app')

@section('title', ($sectionHeading !== 'Featured Products' ? $sectionHeading : 'Home') . ' - GAP Publications House')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6">
    <div id="hero-slider" class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-950 via-blue-800 to-blue-700 text-white shadow-xl border-b-4 border-orange-500">
        <div id="slider-track" class="flex transition-transform duration-500 ease-out will-change-transform">
            @forelse($sliderProducts as $index => $slideProduct)
                <div class="w-full shrink-0 grid grid-cols-1 md:grid-cols-2 items-center gap-5 sm:gap-8 p-5 pb-12 sm:p-10 lg:p-14">
                    <div class="space-y-3 sm:space-y-5 order-2 md:order-1">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-500/20 text-orange-200 border border-orange-400/30">
                            {{ $slideProduct->category?->name ?? 'Featured' }}
                        </span>
                        <h1 class="text-xl sm:text-3xl lg:text-5xl font-extrabold leading-tight">
                            {{ $slideProduct->name }}
                        </h1>
                        <p class="text-blue-100 text-sm sm:text-base max-w-lg line-clamp-2 sm:line-clamp-3">
                            {{ trim(strip_tags($slideProduct->description ?? '')) ?: 'Discover our latest collection crafted for everyday quality and style.' }}
                        </p>
                        <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-1">
                            <span class="text-2xl sm:text-3xl font-extrabold text-orange-400 w-full sm:w-auto">
                                ₹{{ number_format($slideProduct->price, 2) }}
                            </span>
                            <form action="{{ route('cart.add', $slideProduct) }}" method="POST" class="w-full sm:w-auto">
                                @csrf
                                <button type="submit" class="w-full sm:w-auto px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm sm:text-base font-bold transition shadow-md">
                                    Add to Cart &amp; Buy
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="flex justify-center order-1 md:order-2">
                        <div class="w-full max-w-sm sm:max-w-md h-52 sm:h-72 lg:h-80 rounded-2xl bg-white/10 p-3 sm:p-4 flex items-center justify-center overflow-hidden shadow-inner border border-white/20">
                            <img src="{{ $slideProduct->image_url }}"
                                 alt="{{ $slideProduct->name }}"
                                 loading="eager"
                                 decoding="sync"
                                 fetchpriority="high"
                                 class="slider-img w-full h-full object-contain rounded-xl">
                        </div>
                    </div>
                </div>
            @empty
                <div class="w-full shrink-0 p-10 sm:p-16 text-center space-y-4">
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-500/20 text-orange-200">New Arrivals</span>
                    <h1 class="text-2xl sm:text-5xl font-extrabold">Welcome to GAP <span class="text-orange-400">Publications House</span></h1>
                    <p class="text-blue-100 max-w-xl mx-auto text-sm sm:text-base">Add categories and products from the Admin Panel to showcase them right here in the slider and product grid.</p>
                </div>
            @endforelse
        </div>

        @if($sliderProducts->count() > 1)
            <button type="button" id="slider-prev" aria-label="Previous slide"
                    class="hidden sm:flex absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 hover:bg-black/50 text-white items-center justify-center backdrop-blur transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button type="button" id="slider-next" aria-label="Next slide"
                    class="hidden sm:flex absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 hover:bg-black/50 text-white items-center justify-center backdrop-blur transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <div id="slider-dots" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2">
                @foreach($sliderProducts as $index => $slideProduct)
                    <button type="button" data-slide="{{ $index }}"
                            class="slider-dot h-2.5 rounded-full transition-all {{ $index === 0 ? 'w-7 bg-orange-400' : 'w-2.5 bg-white/40' }}"
                            aria-label="Go to slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section id="products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <div id="products-section-container">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6 sm:mb-8">
            <h2 id="products-section-heading" class="text-xl sm:text-3xl font-extrabold text-blue-950">
                {{ $sectionHeading }}
            </h2>
        </div>

        <div id="products-grid-container" class="transition-opacity duration-200">
            @include('frontend.partials.product-cards', ['products' => $products])
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const track = document.getElementById('slider-track');
        if (!track) return;

        const slides = track.children.length;
        if (slides <= 1) return;

        // Preload and decode all slider images upfront so rotation has zero flash/load delay
        track.querySelectorAll('img.slider-img').forEach(img => {
            const preload = new Image();
            preload.src = img.currentSrc || img.src;
            if (typeof preload.decode === 'function') {
                preload.decode().catch(() => {});
            }
            if (typeof img.decode === 'function') {
                img.decode().catch(() => {});
            }
        });

        let current = 0;
        const dots = document.querySelectorAll('.slider-dot');
        const prevBtn = document.getElementById('slider-prev');
        const nextBtn = document.getElementById('slider-next');

        function goToSlide(index) {
            current = (index + slides) % slides;
            track.style.transform = `translateX(-${current * 100}%)`;
            dots.forEach((dot, i) => {
                dot.classList.toggle('w-7', i === current);
                dot.classList.toggle('bg-orange-400', i === current);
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

        // Touch swipe support for mobile devices
        let touchStartX = 0;
        sliderEl?.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        sliderEl?.addEventListener('touchend', (e) => {
            const diff = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(diff) > 40) {
                goToSlide(diff < 0 ? current + 1 : current - 1);
            }
        }, { passive: true });
    })();
</script>
@endpush
