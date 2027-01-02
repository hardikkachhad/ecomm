<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - GAP Publications House')</title>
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
        .admin-modal-overlay {
            opacity: 0;
            transition: opacity 220ms cubic-bezier(0.16, 1, 0.3, 1);
        }
        .admin-modal-overlay.is-open {
            opacity: 1;
        }
        .admin-modal-overlay > div {
            opacity: 0;
            transform: translateY(16px) scale(0.96);
            transition: opacity 240ms cubic-bezier(0.16, 1, 0.3, 1), transform 240ms cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .admin-modal-overlay.is-open > div {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex antialiased overflow-x-hidden">
    @php
        $userRoleLabel = auth()->user()->roles->pluck('name')->map(fn ($r) => ucfirst($r))->join(', ') ?: 'Staff';
    @endphp

    <aside class="w-56 bg-gradient-to-b from-slate-900 via-blue-950 to-slate-900 text-slate-200 hidden lg:flex flex-col shrink-0 sticky top-0 h-screen border-r border-blue-900/50">
        <div class="h-16 flex items-center px-6 border-b border-blue-900/60 shrink-0">
            <a href="{{ route(auth()->user()->firstAdminRoute()) }}" class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-orange-500 text-white flex items-center justify-center font-bold shrink-0 shadow-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <span class="block text-sm font-bold text-white truncate">{{ auth()->user()->name }}</span>
                    <span class="block text-[11px] text-orange-300 font-medium truncate">{{ $userRoleLabel }}</span>
                </div>
            </a>
        </div>

        <nav id="admin-sidebar-nav" class="flex-1 overflow-y-auto p-4 space-y-1.5 text-sm font-medium">
            @foreach($adminSidebarItems as $sidebarItem)
                <a href="{{ $sidebarItem->resolvedUrl() }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ $sidebarItem->isCurrentlyActive() ? 'bg-blue-600 text-white shadow-sm' : 'hover:bg-blue-900/60 text-slate-200' }}">
                    <span class="w-2 h-2 rounded-full {{ $sidebarItem->isCurrentlyActive() ? 'bg-orange-400' : 'bg-blue-400/50' }} shrink-0"></span>
                    <span class="truncate">{{ $sidebarItem->title }}</span>
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-blue-900/60 space-y-2 shrink-0">
            <a href="{{ route('home') }}" class="block w-full text-center px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-sm font-bold text-white shadow-sm transition">
                View Storefront
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-red-500/15 hover:bg-red-500/25 text-red-300 text-sm font-semibold transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div id="admin-mobile-drawer" class="fixed inset-0 z-50 hidden lg:hidden">
        <div id="admin-drawer-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <aside class="relative w-72 max-w-[85vw] bg-gradient-to-b from-slate-900 via-blue-950 to-slate-900 text-slate-200 h-full flex flex-col shadow-2xl z-10">
            <div class="h-16 flex items-center justify-between px-5 border-b border-blue-900/60">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-orange-500 text-white flex items-center justify-center font-bold shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <span class="block text-sm font-bold text-white truncate">{{ auth()->user()->name }}</span>
                        <span class="block text-[11px] text-orange-300 truncate">{{ $userRoleLabel }}</span>
                    </div>
                </div>
                <button type="button" id="close-admin-drawer" class="w-8 h-8 rounded-lg bg-blue-900/70 text-slate-200 hover:text-white flex items-center justify-center text-xl">&times;</button>
            </div>

            <nav id="admin-drawer-nav" class="flex-1 overflow-y-auto p-4 space-y-1.5 text-sm font-medium">
                @foreach($adminSidebarItems as $sidebarItem)
                    <a href="{{ $sidebarItem->resolvedUrl() }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ $sidebarItem->isCurrentlyActive() ? 'bg-blue-600 text-white shadow-sm' : 'hover:bg-blue-900/60 text-slate-200' }}">
                        <span class="w-2 h-2 rounded-full {{ $sidebarItem->isCurrentlyActive() ? 'bg-orange-400' : 'bg-blue-400/50' }} shrink-0"></span>
                        <span class="truncate">{{ $sidebarItem->title }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-blue-900/60 space-y-2">
                <a href="{{ route('home') }}" class="block w-full text-center px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-sm font-bold text-white">
                    View Storefront
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-red-500/20 text-red-300 text-sm font-semibold">
                        Logout
                    </button>
                </form>
            </div>
        </aside>
    </div>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="open-admin-drawer" aria-label="Open menu"
                        class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-blue-50 hover:text-blue-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-base sm:text-lg font-extrabold text-slate-800 truncate">@yield('header', 'Admin Dashboard')</h1>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 text-sm shrink-0">
                <a href="{{ route('home') }}" class="hidden sm:inline-block lg:hidden px-3 py-1.5 rounded-xl bg-orange-500 text-white font-semibold text-xs">
                    Storefront
                </a>
                <span class="px-2.5 sm:px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200/70 font-semibold text-xs sm:text-sm max-w-[130px] sm:max-w-none truncate">
                    {{ auth()->user()->name }} <span class="text-orange-600">({{ $userRoleLabel }})</span>
                </span>
            </div>
        </header>

        <div id="admin-mobile-nav" class="lg:hidden bg-blue-950 text-white px-4 py-2 flex gap-2 overflow-x-auto no-scrollbar text-xs font-medium">
            @foreach($adminSidebarItems as $sidebarItem)
                <a href="{{ $sidebarItem->resolvedUrl() }}"
                   class="px-3 py-1.5 rounded-lg whitespace-nowrap transition {{ $sidebarItem->isCurrentlyActive() ? 'bg-orange-500 text-white font-bold' : 'bg-blue-900/80 text-blue-100' }}">
                    {{ $sidebarItem->title }}
                </a>
            @endforeach
        </div>

        <main class="flex-1 p-4 sm:p-5 lg:p-6 space-y-6 min-w-0">
            @if($errors->any())
                <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 shadow-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            const drawer = document.getElementById('admin-mobile-drawer');
            const openBtn = document.getElementById('open-admin-drawer');
            const closeBtn = document.getElementById('close-admin-drawer');
            const backdrop = document.getElementById('admin-drawer-backdrop');

            function closeDrawer() {
                drawer?.classList.add('hidden');
            }

            openBtn?.addEventListener('click', () => drawer?.classList.remove('hidden'));
            closeBtn?.addEventListener('click', closeDrawer);
            backdrop?.addEventListener('click', closeDrawer);
        })();

        window.showAdminAlert = function (action, message) {
            const titles = {
                add: 'Added!',
                update: 'Updated!',
                delete: 'Deleted!',
                error: 'Error!',
            };
            const icon = action === 'error' ? 'error' : 'success';

            return Swal.fire({
                icon,
                title: titles[action] || 'Success!',
                text: message,
                timer: action === 'error' ? undefined : 2200,
                showConfirmButton: action === 'error',
                confirmButtonColor: '#2563eb',
            });
        };

        window.confirmAdminDelete = async function (title = 'Are you sure?', text = 'You will not be able to recover this item!') {
            const result = await Swal.fire({
                title,
                text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
            });

            return result.isConfirmed;
        };

        window.showAdminToast = function (message, type = 'success') {
            return window.showAdminAlert(type === 'error' ? 'error' : 'add', message);
        };

        window.refreshAdminSidebar = function (items) {
            const desktopNav = document.getElementById('admin-sidebar-nav');
            const drawerNav = document.getElementById('admin-drawer-nav');
            const mobileNav = document.getElementById('admin-mobile-nav');
            const esc = (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

            const renderFullNav = (list) => list.map(item => `
                <a href="${esc(item.href)}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition ${item.is_active ? 'bg-blue-600 text-white shadow-sm' : 'hover:bg-blue-900/60 text-slate-200'}">
                    <span class="w-2 h-2 rounded-full ${item.is_active ? 'bg-orange-400' : 'bg-blue-400/50'} shrink-0"></span>
                    <span class="truncate">${esc(item.title)}</span>
                </a>
            `).join('');

            if (desktopNav && Array.isArray(items)) {
                desktopNav.innerHTML = renderFullNav(items);
            }
            if (drawerNav && Array.isArray(items)) {
                drawerNav.innerHTML = renderFullNav(items);
            }
            if (mobileNav && Array.isArray(items)) {
                mobileNav.innerHTML = items.map(item => `
                    <a href="${esc(item.href)}" class="px-3 py-1.5 rounded-lg whitespace-nowrap transition ${item.is_active ? 'bg-orange-500 text-white font-bold' : 'bg-blue-900/80 text-blue-100'}">${esc(item.title)}</a>
                `).join('');
            }
        };

        const ADMIN_MODAL_IDS = ['category-modal', 'product-modal', 'role-modal', 'permission-modal', 'user-modal', 'sidebar-modal'];
        ADMIN_MODAL_IDS.forEach(id => {
            document.getElementById(id)?.classList.add('admin-modal-overlay');
        });

        window.openAdminModal = function (modalEl, focusEl = null) {
            if (!modalEl) return;
            modalEl.classList.add('admin-modal-overlay');
            if (modalEl._closeTimer) {
                clearTimeout(modalEl._closeTimer);
                modalEl._closeTimer = null;
            }
            const scrollable = modalEl.querySelector('.overflow-y-auto');
            if (scrollable) scrollable.scrollTop = 0;

            modalEl.classList.remove('hidden');
            modalEl.classList.add('flex');
            void modalEl.offsetWidth;

            requestAnimationFrame(() => {
                modalEl.classList.add('is-open');
                if (focusEl && typeof focusEl.focus === 'function') {
                    setTimeout(() => focusEl.focus({ preventScroll: true }), 90);
                }
            });
        };

        window.closeAdminModal = function (modalEl) {
            if (!modalEl || modalEl.classList.contains('hidden')) return;
            modalEl.classList.add('admin-modal-overlay');
            modalEl.classList.remove('is-open');
            if (modalEl._closeTimer) {
                clearTimeout(modalEl._closeTimer);
            }
            modalEl._closeTimer = setTimeout(() => {
                modalEl.classList.add('hidden');
                modalEl.classList.remove('flex');
                modalEl._closeTimer = null;
            }, 220);
        };

        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            document.getElementById('admin-mobile-drawer')?.classList.add('hidden');
            ADMIN_MODAL_IDS.forEach(id => {
                const modalEl = document.getElementById(id);
                if (modalEl && !modalEl.classList.contains('hidden')) {
                    window.closeAdminModal(modalEl);
                }
            });
        });

        @if(session('success'))
            window.showAdminAlert('update', @json(session('success')));
        @elseif(session('warning'))
            Swal.fire({ icon: 'warning', title: 'Notice', text: @json(session('warning')), confirmButtonColor: '#2563eb' });
        @elseif(session('error'))
            window.showAdminAlert('error', @json(session('error')));
        @endif
    </script>
    @stack('scripts')
</body>
</html>
