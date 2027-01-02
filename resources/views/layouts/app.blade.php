<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GAP Publications House')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/gmp-logo.svg') }}">
    <link rel="shortcut icon" href="{{ asset('images/gmp-logo.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col antialiased overflow-x-hidden">
    @php
        $cartSession = session('cart', []);
        $cartCount = collect($cartSession)->sum('quantity');
        $categoryRouteValue = request()->route('category');
        $currentHeaderCategorySlug = is_object($categoryRouteValue)
            ? $categoryRouteValue->slug
            : trim((string) request('category', ''));
        $currentHeaderCategoryLabel = ($headerCategories ?? collect())->firstWhere('slug', $currentHeaderCategorySlug)?->name ?? 'All Categories';
    @endphp

    @unless(request()->routeIs('login'))
        <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-blue-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-14 sm:h-16 gap-2 sm:gap-3">
                    <a href="{{ route('home') }}" class="flex items-center min-w-0 pl-2.5 sm:pl-3 border-l-4 border-orange-500 py-0.5 group">
                        <span class="text-sm sm:text-lg xl:text-xl font-extrabold tracking-tight text-blue-950 truncate group-hover:text-blue-700 transition">
                            GAP <span class="text-orange-500">Publications House</span>
                        </span>
                    </a>

                    <div id="desktop-search-wrapper" class="relative hidden lg:flex flex-1 min-w-0 lg:max-w-xs xl:max-w-md lg:mx-2 xl:mx-4">
                        <form action="{{ route('home') }}#products" method="GET" class="w-full header-search-form">
                            <div class="relative w-full">
                                <input type="text" name="search" value="{{ request('search') }}"
                                       autocomplete="off"
                                       placeholder="Search products or category..."
                                       class="header-search-input w-full pl-4 pr-10 py-2 text-sm rounded-full border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <button type="submit" aria-label="Search" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-orange-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                        <div id="header-search-results"
                             class="hidden absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl border border-blue-100 shadow-2xl overflow-hidden z-50 max-h-96 overflow-y-auto divide-y divide-slate-100"></div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3 text-sm font-medium shrink-0">
                        <a href="{{ route('home') }}" class="hidden lg:inline-block px-3 py-2 rounded-xl text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition">
                            Home
                        </a>

                        <div class="hidden sm:block relative category-dropdown-wrapper">
                            <button type="button" aria-expanded="false" aria-label="Filter by category"
                                    class="category-dropdown-trigger inline-flex items-center gap-2 pl-3.5 pr-3 py-1.5 sm:py-2 rounded-xl border border-blue-200 bg-blue-50/80 hover:bg-orange-50 hover:border-orange-400 text-blue-900 hover:text-orange-600 text-xs sm:text-sm font-semibold shadow-sm transition cursor-pointer">
                                <svg class="w-4 h-4 text-orange-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                                </svg>
                                <span class="category-trigger-label lg:max-w-[100px] xl:max-w-[140px] truncate">{{ $currentHeaderCategoryLabel }}</span>
                                <svg class="category-chevron w-4 h-4 text-orange-500 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div class="category-dropdown-menu hidden absolute right-0 top-full mt-2 w-60 bg-white rounded-2xl border border-blue-100 shadow-2xl overflow-hidden z-50">
                                @include('frontend.partials.category-dropdown-items', [
                                    'headerCategories' => $headerCategories ?? collect(),
                                    'currentHeaderCategorySlug' => $currentHeaderCategorySlug,
                                ])
                            </div>
                        </div>

                        <div class="hidden lg:flex items-center gap-2">
                            @auth
                                @if(auth()->user()->canAccessAdminPanel())
                                    <a href="{{ route(auth()->user()->firstAdminRoute()) }}" class="px-3 py-2 rounded-xl bg-orange-100 text-orange-700 hover:bg-orange-200 font-semibold transition whitespace-nowrap">
                                        Admin Panel
                                    </a>
                                @endif

                                <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-xl text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition whitespace-nowrap">
                                    My Orders
                                </a>

                                <div class="hidden xl:flex items-center gap-2 pl-2 border-l border-slate-200">
                                    <span class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                    <span class="text-slate-700 font-semibold max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                </div>

                                <form action="{{ route('logout') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-2 rounded-xl text-red-600 hover:bg-red-50 font-semibold transition">
                                        Logout
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl text-blue-700 hover:text-blue-800 hover:bg-blue-50 font-semibold transition">
                                    Login
                                </a>
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-semibold shadow-sm transition">
                                    Register
                                </a>
                            @endauth
                        </div>

                        <a id="header-cart-link" href="{{ route('cart.index') }}"
                           aria-label="View cart, {{ $cartCount }} items"
                           class="relative p-2 rounded-xl text-blue-900 hover:bg-orange-50 hover:text-orange-600 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m-9 5a1 1 0 100 2 1 1 0 000-2zm8 0a1 1 0 100 2 1 1 0 000-2z"/>
                            </svg>
                            <span id="header-cart-badge"
                                  class="{{ $cartCount > 0 ? 'inline-flex' : 'hidden' }} absolute -top-1 -right-1 min-w-5 h-5 px-1 items-center justify-center rounded-full bg-orange-500 text-white text-[10px] font-extrabold"
                                  aria-live="polite">{{ $cartCount }}</span>
                        </a>

                        <button type="button" id="mobile-nav-toggle" aria-label="Toggle Menu"
                                class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="lg:hidden pb-3 pt-1 border-t border-slate-100">
                    <div class="relative" id="mobile-search-wrapper">
                        <form action="{{ route('home') }}#products" method="GET" class="header-search-form">
                            <div class="relative">
                                <input type="text" name="search" value="{{ request('search') }}"
                                       autocomplete="off"
                                       placeholder="Search products or category..."
                                       class="header-search-input w-full pl-4 pr-10 py-2 text-sm rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <button type="submit" aria-label="Search" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-orange-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                        <div id="mobile-search-results"
                             class="hidden absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl border border-blue-100 shadow-2xl overflow-hidden z-50 max-h-72 overflow-y-auto divide-y divide-slate-100"></div>
                    </div>
                </div>
            </div>

            <div id="mobile-nav-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3 shadow-lg">

                <div class="sm:hidden relative category-dropdown-wrapper">
                    <button type="button" aria-expanded="false" aria-label="Filter by category"
                            class="category-dropdown-trigger w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-blue-200 bg-blue-50/80 hover:bg-orange-50 hover:border-orange-400 text-blue-900 text-sm font-semibold transition">
                        <span class="flex items-center gap-2 truncate">
                            <svg class="w-4 h-4 text-orange-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                            <span class="category-trigger-label truncate">{{ $currentHeaderCategoryLabel }}</span>
                        </span>
                        <svg class="category-chevron w-4 h-4 text-orange-500 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div class="category-dropdown-menu hidden mt-2 w-full bg-white rounded-2xl border border-blue-100 shadow-lg overflow-hidden">
                        @include('frontend.partials.category-dropdown-items', [
                            'headerCategories' => $headerCategories ?? collect(),
                            'currentHeaderCategorySlug' => $currentHeaderCategorySlug,
                        ])
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 text-sm font-semibold">
                    <a href="{{ route('home') }}" class="px-3 py-2.5 rounded-xl bg-slate-50 text-slate-700 hover:bg-blue-50 hover:text-blue-600 text-center">
                        Home
                    </a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="px-3 py-2.5 rounded-xl bg-slate-50 text-slate-700 hover:bg-blue-50 hover:text-blue-600 text-center">
                            My Orders
                        </a>
                        @if(auth()->user()->canAccessAdminPanel())
                            <a href="{{ route(auth()->user()->firstAdminRoute()) }}" class="px-3 py-2.5 rounded-xl bg-orange-100 text-orange-700 text-center">
                                Admin Panel
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-2.5 rounded-xl border border-blue-200 text-blue-700 text-center">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-3 py-2.5 rounded-xl bg-orange-500 text-white text-center">
                            Register
                        </a>
                    @endauth
                </div>

                @auth
                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-sm">
                        <span class="font-semibold text-slate-700 truncate">{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 font-semibold text-xs">
                                Logout
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </header>
    @endunless

    @if($errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 shadow-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-blue-950 text-blue-100 mt-16 border-t-4 border-orange-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 text-sm text-center">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="font-medium">&copy; 2027 Shreeji Chemical Industries. All Rights Reserved.</p>
                <p class="text-xs text-blue-200">
                    Proudly created by
                    <a href="https://wiketech.in/" target="_blank" rel="noopener noreferrer"
                       class="font-semibold text-orange-400 transition hover:text-orange-300">Wiketech</a>
                </p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-nav-toggle')?.addEventListener('click', () => {
            document.getElementById('mobile-nav-menu')?.classList.toggle('hidden');
        });

        (function () {
            const dropdownWrappers = Array.from(document.querySelectorAll('.category-dropdown-wrapper'));
            const categoryOptions = Array.from(document.querySelectorAll('.category-option-btn'));
            const categoryLabels = Array.from(document.querySelectorAll('.category-trigger-label'));
            const searchInputs = Array.from(document.querySelectorAll('.header-search-input'));
            const searchForms = Array.from(document.querySelectorAll('.header-search-form'));
            const desktopResults = document.getElementById('header-search-results');
            const mobileResults = document.getElementById('mobile-search-results');
            const homeUrl = @json(route('home'));
            const categoryUrlTemplate = @json(route('categories.show', ['category' => '__category_slug__']));
            let searchTimer = null;

            function categoryUrl(slug) {
                return new URL(
                    categoryUrlTemplate.replace('__category_slug__', encodeURIComponent(slug)),
                    window.location.origin
                );
            }

            function escHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function closeCategoryDropdowns() {
                dropdownWrappers.forEach(wrap => {
                    wrap.querySelector('.category-dropdown-menu')?.classList.add('hidden');
                    wrap.querySelector('.category-dropdown-trigger')?.setAttribute('aria-expanded', 'false');
                    wrap.querySelector('.category-chevron')?.classList.remove('rotate-180');
                });
            }

            function syncCategoryControls(slug) {
                let matchedLabel = 'All Categories';

                categoryOptions.forEach(opt => {
                    const isActive = (opt.dataset.slug || '') === (slug || '');
                    if (isActive && opt.dataset.label) {
                        matchedLabel = opt.dataset.label;
                    }
                    opt.classList.toggle('bg-blue-50', isActive);
                    opt.classList.toggle('text-blue-700', isActive);
                    opt.classList.toggle('font-bold', isActive);
                    opt.classList.toggle('text-slate-700', !isActive);
                    opt.classList.toggle('font-medium', !isActive);

                    const dot = opt.querySelector('.category-option-dot');
                    if (dot) {
                        dot.classList.toggle('bg-orange-500', isActive);
                        dot.classList.toggle('bg-blue-300', !isActive);
                    }
                });

                categoryLabels.forEach(el => {
                    el.textContent = matchedLabel;
                });
                document.querySelectorAll('.category-hidden-input').forEach(inp => {
                    inp.value = slug;
                });
            }

            function syncSearchInputs(val, sourceEl) {
                searchInputs.forEach(inp => {
                    if (inp !== sourceEl) inp.value = val;
                });
            }

            function hideSearchDropdowns() {
                desktopResults?.classList.add('hidden');
                mobileResults?.classList.add('hidden');
            }

            function renderSearchDropdown(items, query) {
                const targets = [desktopResults, mobileResults].filter(Boolean);
                if (!targets.length) return;

                if (!query) {
                    hideSearchDropdowns();
                    return;
                }

                const html = items && items.length
                    ? items.map(item => `
                        <button type="button" data-search-value="${escHtml(item.name)}"
                                class="header-search-result w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-blue-50/70 transition">
                            <img src="${escHtml(item.image_url)}" alt="${escHtml(item.name)}" class="w-12 h-12 rounded-xl object-cover bg-slate-100 shrink-0 border border-slate-200">
                            <div class="min-w-0 flex-1 space-y-1">
                                <p class="text-sm font-bold text-slate-900 truncate">${escHtml(item.name)}</p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    ${escHtml(item.category)}
                                </span>
                            </div>
                            <span class="text-sm font-extrabold text-orange-600 whitespace-nowrap">${escHtml(item.formatted_price)}</span>
                        </button>
                    `).join('')
                    : `<div class="px-4 py-5 text-center text-sm text-slate-500">No products found for "<strong>${escHtml(query)}</strong>".</div>`;

                targets.forEach(el => {
                    el.innerHTML = html;
                    el.classList.remove('hidden');
                });
            }

            async function fetchLiveSearchDropdown(query) {
                if (!query) {
                    hideSearchDropdowns();
                    return;
                }

                const url = new URL(homeUrl, window.location.origin);
                url.searchParams.set('live_search', '1');
                url.searchParams.set('search', query);

                try {
                    const res = await fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    renderSearchDropdown(data.items || [], query);
                } catch (_) {}
            }

            async function fetchHomeFilter({ slug, search, pushUrl = true, scrollToProducts = false }) {
                const sectionContainer = document.getElementById('products-section-container');
                const categorySections = document.getElementById('category-sections');
                const headingEl = document.getElementById('products-section-heading');
                const gridContainer = document.getElementById('products-grid-container');

                const url = slug ? categoryUrl(slug) : new URL(homeUrl, window.location.origin);
                if (search) url.searchParams.set('search', search);

                if (gridContainer) gridContainer.classList.add('opacity-50');
                try {
                    const res = await fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                    if (!res.ok) throw new Error('Request failed');

                    const data = await res.json();

                    if (sectionContainer && headingEl && gridContainer) {
                        categorySections?.classList.add('hidden');
                        sectionContainer.classList.remove('hidden');
                        headingEl.textContent = data.heading;
                        gridContainer.innerHTML = data.html;
                        syncCategoryControls(data.category_slug || '');
                        document.title = (data.category_slug || data.search)
                            ? `${data.heading} - GAP Publications House`
                            : 'Home - GAP Publications House';

                        if (pushUrl) {
                            window.history.pushState({ category: data.category_slug || '', search: search || '' }, '', url.toString());
                        }
                        if (scrollToProducts) {
                            sectionContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    }
                } catch (_) {
                    window.location.href = url.toString();
                } finally {
                    if (gridContainer) gridContainer.classList.remove('opacity-50');
                }
            }

            function showCategorySections(pushUrl = true) {
                const categorySections = document.getElementById('category-sections');
                const sectionContainer = document.getElementById('products-section-container');
                if (!categorySections || !sectionContainer) {
                    window.location.href = homeUrl;
                    return;
                }

                categorySections.classList.remove('hidden');
                sectionContainer.classList.add('hidden');
                syncCategoryControls('');
                syncSearchInputs('', null);
                hideSearchDropdowns();
                document.title = 'Home - GAP Publications House';

                if (pushUrl) {
                    window.history.pushState({ category: '', search: '' }, '', homeUrl);
                }
            }

            dropdownWrappers.forEach(wrap => {
                const trigger = wrap.querySelector('.category-dropdown-trigger');
                const menu = wrap.querySelector('.category-dropdown-menu');
                const chevron = wrap.querySelector('.category-chevron');
                if (!trigger || !menu) return;

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const willOpen = menu.classList.contains('hidden');
                    closeCategoryDropdowns();
                    hideSearchDropdowns();
                    if (willOpen) {
                        menu.classList.remove('hidden');
                        trigger.setAttribute('aria-expanded', 'true');
                        chevron?.classList.add('rotate-180');
                    }
                });
            });

            categoryOptions.forEach(opt => {
                opt.addEventListener('click', async () => {
                    const slug = opt.dataset.slug || '';
                    closeCategoryDropdowns();
                    hideSearchDropdowns();
                    syncSearchInputs('', null);

                    const sectionContainer = document.getElementById('products-section-container');
                    if (!sectionContainer) {
                        const targetUrl = slug
                            ? categoryUrl(slug)
                            : new URL(homeUrl, window.location.origin);
                        window.location.href = targetUrl.toString();
                        return;
                    }

                    if (!slug) {
                        showCategorySections();
                        document.getElementById('mobile-nav-menu')?.classList.add('hidden');
                        return;
                    }

                    await fetchHomeFilter({ slug, search: '', pushUrl: true });
                    document.getElementById('mobile-nav-menu')?.classList.add('hidden');
                });
            });

            searchInputs.forEach(inputEl => {
                inputEl.addEventListener('input', () => {
                    closeCategoryDropdowns();
                    const val = inputEl.value;
                    syncSearchInputs(val, inputEl);
                    clearTimeout(searchTimer);
                    const trimmed = val.trim();

                    if (!trimmed) {
                        hideSearchDropdowns();
                        return;
                    }

                    searchTimer = setTimeout(() => {
                        fetchLiveSearchDropdown(trimmed);
                    }, 220);
                });
            });

            searchForms.forEach(formEl => {
                formEl.addEventListener('submit', async (e) => {
                    const sectionContainer = document.getElementById('products-section-container');
                    if (!sectionContainer) return;

                    e.preventDefault();
                    closeCategoryDropdowns();
                    hideSearchDropdowns();
                    const val = (formEl.querySelector('.header-search-input')?.value || '').trim();
                    syncCategoryControls('');
                    if (!val) {
                        showCategorySections();
                        return;
                    }
                    await fetchHomeFilter({ slug: '', search: val, pushUrl: true, scrollToProducts: true });
                    document.getElementById('mobile-nav-menu')?.classList.add('hidden');
                });
            });

            document.addEventListener('click', async event => {
                const viewAllLink = event.target.closest('[data-view-all-category]');
                if (viewAllLink) {
                    const slug = viewAllLink.dataset.categorySlug || '';
                    if (!slug) return;

                    event.preventDefault();
                    syncSearchInputs('', null);
                    hideSearchDropdowns();
                    await fetchHomeFilter({ slug, search: '', pushUrl: true, scrollToProducts: true });
                    return;
                }

                const result = event.target.closest('.header-search-result');
                if (!result) return;

                const query = result.dataset.searchValue || '';
                syncSearchInputs(query, null);
                hideSearchDropdowns();

                if (document.getElementById('products-section-container')) {
                    syncCategoryControls('');
                    await fetchHomeFilter({ slug: '', search: query, pushUrl: true, scrollToProducts: true });
                    return;
                }

                const url = new URL(homeUrl, window.location.origin);
                url.searchParams.set('search', query);
                window.location.href = url.toString();
            });

            document.addEventListener('click', (e) => {
                if (!e.target.closest('.category-dropdown-wrapper')) {
                    closeCategoryDropdowns();
                }
                if (!e.target.closest('#desktop-search-wrapper') && !e.target.closest('#mobile-search-wrapper')) {
                    hideSearchDropdowns();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeCategoryDropdowns();
                    hideSearchDropdowns();
                }
            });

            window.addEventListener('popstate', () => {
                const sectionContainer = document.getElementById('products-section-container');
                if (!sectionContainer) return;
                const params = new URLSearchParams(window.location.search);
                const s = params.get('search') || '';
                const categoryPath = window.location.pathname.match(/\/category\/([^/]+)\/?$/);
                const slug = categoryPath ? decodeURIComponent(categoryPath[1]) : (params.get('category') || '');
                if (!slug && !s) {
                    showCategorySections(false);
                    return;
                }
                syncSearchInputs(s, null);
                fetchHomeFilter({ slug, search: s, pushUrl: false });
            });
        })();

        window.updateHeaderCartBadge = function (count) {
            const badge = document.getElementById('header-cart-badge');
            if (!badge) return;
            const total = Number(count || 0);
            badge.textContent = String(total);
            badge.classList.toggle('hidden', total <= 0);
            badge.classList.toggle('inline-flex', total > 0);
            document.getElementById('header-cart-link')?.setAttribute('aria-label', `View cart, ${total} items`);
        };

        window.showStoreAlert = function (icon, title, text) {
            if (typeof Swal === 'undefined') return;
            return Swal.fire({
                icon,
                title,
                text,
                timer: icon === 'error' ? undefined : 2200,
                showConfirmButton: icon === 'error',
                confirmButtonColor: '#2563eb',
            });
        };

        @if(session('success'))
            window.showStoreAlert('success', 'Success!', @json(session('success')));
        @elseif(session('warning'))
            window.showStoreAlert('warning', 'Notice', @json(session('warning')));
        @elseif(session('error'))
            window.showStoreAlert('error', 'Oops!', @json(session('error')));
        @endif
    </script>

    @stack('scripts')
</body>
</html>
