<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Ecomm Store'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">
    @php
        $cartSession = session('cart', []);
        $cartCount = collect($cartSession)->sum('quantity');
    @endphp

    <!-- Upper Header -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Brand -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-extrabold text-lg shadow-sm">
                        E
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-slate-900">Ecomm<span class="text-indigo-600">Shop</span></span>
                </a>

                <!-- Search Bar -->
                <form action="{{ route('home') }}" method="GET" class="hidden md:flex flex-1 max-w-md mx-4">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="relative w-full">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Search products..."
                               class="w-full pl-4 pr-10 py-2 text-sm rounded-full border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Navigation & Auth -->
                <nav class="flex items-center gap-2 sm:gap-4 text-sm font-medium">
                    <a href="{{ route('home') }}" class="hidden sm:inline-block px-3 py-2 rounded-lg text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition">
                        Home
                    </a>

                    <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-slate-100 hover:bg-indigo-50 text-slate-800 hover:text-indigo-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span>Cart</span>
                        @if($cartCount > 0)
                            <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold leading-none text-white bg-indigo-600 rounded-full">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        @role('admin')
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200 font-semibold transition">
                                Admin Panel
                            </a>
                        @endrole

                        <a href="{{ route('orders.index') }}" class="hidden sm:inline-block px-3 py-2 rounded-lg text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition">
                            My Orders
                        </a>

                        <div class="hidden lg:flex items-center gap-2 pl-2 border-l border-slate-200">
                            <span class="text-slate-700 font-semibold">{{ auth()->user()->name }}</span>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-lg text-red-600 hover:bg-red-50 font-semibold transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-lg text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm transition">
                            Register
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <!-- Flash Notifications -->
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4 space-y-2">
        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('warning'))
            <div class="rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
                {{ session('warning') }}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <p>&copy; {{ date('Y') }} EcommShop. Powered by Laravel & Spatie Roles.</p>
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Shop</a>
                <a href="{{ route('cart.index') }}" class="hover:text-indigo-600">Cart</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="hover:text-indigo-600">My Orders</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-600">Login</a>
                @endauth
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
