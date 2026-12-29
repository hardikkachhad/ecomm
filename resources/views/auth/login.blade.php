@extends('layouts.app')

@section('title', 'Login - EcommShop')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-extrabold text-slate-900">Sign In</h1>
            <p class="text-sm text-slate-500 mt-1">Login to complete your purchase or manage your store.</p>
        </div>

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                <input id="password" type="password" name="password" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-sm transition">
                Login
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Register here</a>
        </p>

        <div class="mt-6 pt-5 border-t border-slate-100 text-xs text-slate-500 space-y-1">
            <p class="font-semibold text-slate-700">Seeded Accounts (after running db:seed):</p>
            <p>Admin: <code class="bg-slate-100 px-1.5 py-0.5 rounded">kacchadhardik08@gmail.com</code> / <code class="bg-slate-100 px-1.5 py-0.5 rounded">password</code></p>
            <p>User: <code class="bg-slate-100 px-1.5 py-0.5 rounded">user@example.com</code> / <code class="bg-slate-100 px-1.5 py-0.5 rounded">password</code></p>
        </div>
    </div>
</div>
@endsection
