@extends('layouts.app')

@section('title', (($selectedCategory || $search !== '') ? $sectionHeading : 'Home') . ' - GAP Publications House')

    @section('content')
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6">
            <div id="hero-slider"
                class="relative h-[470px] sm:h-[520px] md:h-[380px] lg:h-[400px] overflow-hidden rounded-3xl bg-gradient-to-r from-blue-950 via-blue-800 to-blue-700 text-white shadow-xl border-b-4 border-orange-500">
                <div id="slider-track" class="flex h-full transition-transform duration-500 ease-out will-change-transform">
                    @forelse($sliderProducts as $index => $slideProduct)
                        <div
                            class="w-full h-full shrink-0 grid grid-cols-1 md:grid-cols-2 items-center gap-4 md:gap-8 p-5 pb-11 sm:p-6 sm:pb-12 md:p-8 md:pb-12 lg:px-14 lg:py-10 lg:pb-12">
                            <div class="space-y-2.5 md:space-y-3 lg:space-y-3.5 order-2 md:order-1 min-w-0">
                                <span
                                    class="inline-flex items-center h-[26px] lg:h-[28px] px-3 rounded-full text-xs leading-none font-bold uppercase tracking-wider bg-orange-500/20 text-orange-200 border border-orange-400/30 whitespace-nowrap">
                                    {{ $slideProduct->category?->name ?? 'Featured' }}
                                </span>
                                <h1 class="text-[20px] leading-[28px] max-h-[56px] sm:text-[26px] sm:leading-[34px] sm:max-h-[68px] md:text-[30px] md:leading-[38px] md:max-h-[76px] lg:text-[38px] lg:leading-[46px] lg:max-h-[92px] font-extrabold line-clamp-2 overflow-hidden">
                                    {{ $slideProduct->name }}
                                </h1>
                                <p class="text-blue-100 text-[13px] leading-[20px] max-h-[40px] sm:text-[14px] sm:leading-[22px] sm:max-h-[44px] lg:text-[15px] lg:leading-[24px] lg:max-h-[48px] max-w-lg line-clamp-2 overflow-hidden">
                                    {{ trim(strip_tags($slideProduct->description ?? '')) ?: 'Discover our latest collection crafted for everyday quality and style.' }}
                                </p>
                                <div class="flex flex-nowrap items-center justify-between sm:justify-start gap-2 sm:gap-4 pt-1 lg:pt-2">
                                    <span class="text-[17px] leading-[26px] sm:text-[24px] sm:leading-[32px] md:text-[26px] lg:text-[30px] lg:leading-[36px] font-extrabold text-orange-400 whitespace-nowrap">
                                        ₹{{ number_format($slideProduct->price, 2) }}
                                    </span>
                                    <form action="{{ route('cart.add', $slideProduct) }}" method="POST" class="shrink-0" data-ajax-cart-form>
                                        @csrf
                                        <button type="submit"
                                            class="w-[136px] h-[38px] sm:w-[190px] sm:h-[44px] md:w-[195px] md:h-[46px] lg:w-[205px] lg:h-[48px] inline-flex items-center justify-center rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-[12px] sm:text-[14px] lg:text-[15px] leading-none font-bold whitespace-nowrap transition shadow-md">
                                            <span data-add-cart-label>Add to Cart &amp; Buy</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="flex justify-center order-1 md:order-2">
                                <div
                                    class="w-[280px] max-w-full h-[180px] sm:w-[360px] sm:h-[210px] md:w-[330px] md:h-[250px] lg:w-[440px] lg:h-[300px] shrink-0 rounded-2xl bg-white/10 p-2 sm:p-2.5 flex items-center justify-center overflow-hidden shadow-inner border border-white/20">
                                    <img src="{{ $slideProduct->image_url }}" alt="{{ $slideProduct->name }}"
                                        loading="eager" decoding="sync" fetchpriority="high"
                                        class="slider-img w-full h-full object-cover object-center rounded-xl">
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="w-full h-full shrink-0 p-6 sm:p-12 text-center flex flex-col items-center justify-center space-y-3 sm:space-y-4">
                            <span
                                class="inline-flex px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-500/20 text-orange-200">New
                                Arrivals</span>
                            <h1 class="text-2xl sm:text-5xl font-extrabold">Welcome to GAP <span
                                class="text-orange-400">Publications House</span></h1>
                            <p class="text-blue-100 max-w-xl mx-auto text-sm sm:text-base">Add categories and products
                                from the Admin Panel to showcase them right here in the slider and product grid.</p>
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
            <div id="category-sections" class="{{ $showCategorySections ? '' : 'hidden' }} space-y-10 sm:space-y-14">
                @forelse($categorySections as $categorySection)
                    <section class="space-y-5 sm:space-y-6">
                        <div class="flex flex-col gap-3 border-b border-slate-200 pb-4 sm:flex-row sm:items-end sm:justify-between">
                            <div class="min-w-0">
                                <h2 class="truncate text-xl font-extrabold text-blue-950 sm:text-2xl">
                                    {{ $categorySection->name }}
                                </h2>
                                <div class="mt-2 h-1.5 w-20 rounded-full bg-gradient-to-r from-orange-500 to-amber-300 shadow-md shadow-orange-200"></div>
                            </div>
                            @if($categorySection->products_count > 4)
                                <a href="{{ route('categories.show', $categorySection->slug) }}"
                                   data-view-all-category
                                   data-category-slug="{{ $categorySection->slug }}"
                                   class="group inline-flex min-h-10 items-center justify-center gap-2 self-start rounded-xl border border-orange-200 bg-orange-50 px-4 py-2 text-sm font-bold text-orange-700 transition hover:border-orange-500 hover:bg-orange-500 hover:text-white sm:self-auto">
                                    View All Category
                                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6"/>
                                    </svg>
                                </a>
                            @endif
                        </div>
                        @if($categorySection->products_count > 0)
                            @include('frontend.partials.product-cards', ['products' => $categorySection->products])
                        @else
                            <p class="text-sm text-slate-500">No active products in this category yet.</p>
                        @endif
                    </section>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-600">
                        No active categories or products are available yet.
                    </div>
                @endforelse
            </div>

            <div id="products-section-container" class="{{ $showCategorySections ? 'hidden' : '' }}">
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

            (function () {
                document.addEventListener('submit', async event => {
                    const form = event.target.closest('form[data-ajax-cart-form]');
                    if (!form) return;

                    event.preventDefault();
                    const button = form.querySelector('button[type="submit"]');
                    const label = button?.querySelector('[data-add-cart-label]');
                    if (!button || !label || button.disabled) return;

                    const originalLabel = label.dataset.originalLabel || label.textContent.trim();
                    label.dataset.originalLabel = originalLabel;
                    button.disabled = true;
                    label.textContent = 'Adding...';

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                                'Accept': 'application/json',
                            },
                            body: new FormData(form),
                        });
                        const data = await response.json();
                        if (!response.ok) {
                            throw new Error(data.message || 'Could not add this product to your cart.');
                        }

                        window.updateHeaderCartBadge?.(data.cart_count);
                        label.textContent = 'Added to Cart';
                        window.clearTimeout(button.cartLabelTimer);
                        button.cartLabelTimer = window.setTimeout(() => {
                            label.textContent = originalLabel;
                        }, 1400);
                    } catch (error) {
                        label.textContent = originalLabel;
                        window.showStoreAlert?.(
                            'error',
                            'Could not add to cart',
                            error.message || 'Please try again.'
                        );
                    } finally {
                        button.disabled = false;
                    }
                });
            })();
        </script>
    @endpush
