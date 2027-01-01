@extends('layouts.app')

@section('title', 'Login - GAP Publications House')

@section('content')
<div class="min-h-[calc(100vh-8rem)] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-blue-100 p-6 sm:p-8 border-t-4 border-t-orange-500">
        <div class="text-center mb-6">
            <h1 class="text-xl sm:text-2xl font-extrabold text-blue-950">Sign In to GAP <span class="text-orange-500">Publications House</span></h1>
            <p class="text-sm text-slate-500 mt-1">Login to complete your purchase or manage your store.</p>
        </div>

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="Enter your email address"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required
                       placeholder="Enter your password"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-blue-600 to-orange-500 hover:from-blue-700 hover:to-orange-600 text-white font-bold shadow-sm transition">
                Login
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-orange-600 font-semibold hover:underline">Register here</a>
        </p>

        <p class="text-center text-xs text-slate-500 mt-3">
            <a href="{{ route('home') }}" class="hover:text-blue-600 font-medium">&larr; Back to Shop</a>
        </p>

        <div class="mt-6 pt-5 border-t border-slate-100 text-xs text-slate-500 space-y-1.5 bg-slate-50 rounded-2xl p-3.5">
            <p class="font-bold text-slate-700">Seeded Accounts:</p>
            <p>Admin: <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded">admin@gmail.com</code> / <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded">password</code></p>
            <p>Manager: <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded">manager@gmail.com</code> / <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded">password</code></p>
            <p>Staff: <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded">staff@gmail.com</code> / <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded">password</code></p>
            <p>Customer: <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded">user@example.com</code> / <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded">password</code></p>
        </div>
    </div>
</div>
@endsection
