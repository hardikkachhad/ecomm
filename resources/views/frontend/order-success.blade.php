@extends('layouts.app')

@section('title', 'Order Confirmed - GAP Publications House')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-12">
    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-8 shadow-sm space-y-6">
        <div class="text-center space-y-2">
            <div class="w-16 h-16 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Thank You for Your Purchase!</h1>
            <p class="text-sm text-slate-500">Order <span class="font-bold text-slate-800">{{ $order->order_number }}</span> has been placed and an email notification was sent to Admin.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50 rounded-2xl p-4 text-sm">
            <div>
                <span class="text-slate-400 block text-xs uppercase font-bold">Customer</span>
                <span class="font-semibold text-slate-900">{{ $order->customer_name }}</span>
                <span class="block text-slate-500">{{ $order->customer_email }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-xs uppercase font-bold">Shipping</span>
                <span class="font-semibold text-slate-900">{{ $order->phone }}</span>
                <span class="block text-slate-500">{{ $order->shipping_address }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-xs uppercase font-bold">Payment</span>
                <span class="font-semibold text-slate-900">{{ $order->bank_name ?: 'Bank Card' }}</span>
                <span class="block text-slate-500">
                    {{ $order->card_last4 ? 'Card ending in •••• ' . $order->card_last4 : 'Paid' }}
                </span>
            </div>
        </div>

        <div class="space-y-3">
            <h2 class="text-base font-bold text-slate-900">Purchased Products</h2>
            @foreach($order->items as $item)
                <div class="flex items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-12 h-12 rounded-lg object-cover bg-slate-100 shrink-0">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900 truncate">{{ $item->product_name }}</p>
                            <p class="text-xs text-slate-500">Qty: {{ $item->quantity }} &times; ₹{{ number_format($item->price, 2) }}</p>
                        </div>
                    </div>
                    <span class="font-bold text-slate-900 whitespace-nowrap shrink-0">₹{{ number_format($item->subtotal, 2) }}</span>
                </div>
            @endforeach
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-slate-200">
            <span class="text-lg font-bold text-slate-900">Total Paid</span>
            <span class="text-2xl font-extrabold text-blue-600">₹{{ number_format($order->total_amount, 2) }}</span>
        </div>

        <div class="flex flex-col sm:flex-row justify-center gap-3 pt-2">
            <a href="{{ route('home') }}" class="w-full sm:w-auto text-center px-6 py-3 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm transition">
                Continue Shopping
            </a>
            <a href="{{ route('orders.index') }}" class="w-full sm:w-auto text-center px-6 py-3 rounded-xl border border-blue-200 hover:bg-blue-50 text-blue-700 font-semibold text-sm transition">
                View My Orders
            </a>
        </div>
    </div>
</div>
@endsection
