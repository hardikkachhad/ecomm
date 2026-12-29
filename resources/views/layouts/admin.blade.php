<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - EcommShop')</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-indigo-500 text-white flex items-center justify-center font-bold">A</div>
                <span class="text-lg font-bold text-white">Admin Panel</span>
            </a>
        </div>

        <nav class="flex-1 p-4 space-y-1.5 text-sm font-medium">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                <span>Categories CRUD</span>
            </a>
            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition {{ request()->routeIs('admin.products.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                <span>Products CRUD</span>
            </a>
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                <span>Purchased Orders</span>
            </a>
            <a href="{{ route('admin.emails.index') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition {{ request()->routeIs('admin.emails.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                <span>Email Inbox</span>
            </a>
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
                    {{ auth()->user()->name }} (Admin)
                </span>
            </div>
        </header>

        <!-- Mobile Quick Nav -->
        <div class="md:hidden bg-slate-800 text-white px-4 py-2 flex gap-3 overflow-x-auto text-xs font-medium">
            <a href="{{ route('admin.dashboard') }}" class="px-2.5 py-1 rounded bg-slate-700 whitespace-nowrap">Dashboard</a>
            <a href="{{ route('admin.categories.index') }}" class="px-2.5 py-1 rounded bg-slate-700 whitespace-nowrap">Categories</a>
            <a href="{{ route('admin.products.index') }}" class="px-2.5 py-1 rounded bg-slate-700 whitespace-nowrap">Products</a>
            <a href="{{ route('admin.orders.index') }}" class="px-2.5 py-1 rounded bg-slate-700 whitespace-nowrap">Orders</a>
            <a href="{{ route('admin.emails.index') }}" class="px-2.5 py-1 rounded bg-slate-700 whitespace-nowrap">Emails</a>
        </div>

        <main class="flex-1 p-6 space-y-6">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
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

            @yield('content')
        </main>
    </div>
</body>
</html>
