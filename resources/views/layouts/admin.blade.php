<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - EcommShop')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-200 hidden md:flex flex-col shrink-0">
        <div class="h-16 flex items-center px-6 border-b border-slate-800">
            <a href="{{ route(auth()->user()->firstAdminRoute()) }}" class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-lg bg-indigo-500 text-white flex items-center justify-center font-bold shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <span class="block text-sm font-bold text-white truncate">{{ auth()->user()->name }}</span>
                    <span class="block text-[11px] text-indigo-300 font-medium truncate">
                        {{ auth()->user()->roles->pluck('name')->map(fn ($r) => ucfirst($r))->join(', ') ?: 'Staff' }}
                    </span>
                </div>
            </a>
        </div>

        <nav id="admin-sidebar-nav" class="flex-1 p-4 space-y-1.5 text-sm font-medium">
            @foreach($adminSidebarItems as $sidebarItem)
                <a href="{{ $sidebarItem->resolvedUrl() }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition {{ $sidebarItem->isCurrentlyActive() ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <span>{{ $sidebarItem->title }}</span>
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-slate-800 space-y-2">
            <a href="{{ route('home') }}" class="block w-full text-center px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-sm font-medium text-white transition">
                View Storefront
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-4 py-2 rounded-lg bg-red-600/20 hover:bg-red-600/30 text-red-300 text-sm font-medium transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Bar -->
        <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <h1 class="text-lg font-bold text-slate-800">@yield('header', 'Admin Dashboard')</h1>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('home') }}" class="md:hidden text-indigo-600 font-semibold">Storefront</a>
                <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 font-semibold">
                    {{ auth()->user()->name }} ({{ auth()->user()->roles->pluck('name')->map(fn ($r) => ucfirst($r))->join(', ') ?: 'Staff' }})
                </span>
            </div>
        </header>

        <!-- Mobile Quick Nav -->
        <div id="admin-mobile-nav" class="md:hidden bg-slate-800 text-white px-4 py-2 flex gap-3 overflow-x-auto text-xs font-medium">
            @foreach($adminSidebarItems as $sidebarItem)
                <a href="{{ $sidebarItem->resolvedUrl() }}" class="px-2.5 py-1 rounded bg-slate-700 whitespace-nowrap">{{ $sidebarItem->title }}</a>
            @endforeach
        </div>

        <main class="flex-1 p-6 space-y-6">
            @if($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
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
                confirmButtonColor: '#4f46e5',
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
            const mobileNav = document.getElementById('admin-mobile-nav');
            const esc = (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

            if (desktopNav && Array.isArray(items)) {
                desktopNav.innerHTML = items.map(item => `
                    <a href="${esc(item.href)}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition ${item.is_active ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300'}">
                        <span>${esc(item.title)}</span>
                    </a>
                `).join('');
            }

            if (mobileNav && Array.isArray(items)) {
                mobileNav.innerHTML = items.map(item => `
                    <a href="${esc(item.href)}" class="px-2.5 py-1 rounded bg-slate-700 whitespace-nowrap">${esc(item.title)}</a>
                `).join('');
            }
        };

        // Close any open modal smoothly on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            ['category-modal', 'product-modal', 'role-modal', 'permission-modal', 'user-modal', 'sidebar-modal'].forEach(id => {
                const modalEl = document.getElementById(id);
                if (modalEl && !modalEl.classList.contains('hidden')) {
                    modalEl.classList.add('hidden');
                    modalEl.classList.remove('flex');
                }
            });
        });

        @if(session('success'))
            window.showAdminAlert('update', @json(session('success')));
        @elseif(session('warning'))
            Swal.fire({ icon: 'warning', title: 'Notice', text: @json(session('warning')), confirmButtonColor: '#4f46e5' });
        @elseif(session('error'))
            window.showAdminAlert('error', @json(session('error')));
        @endif
    </script>
    @stack('scripts')
</body>
</html>
