@extends('layouts.app')

@section('title', 'My Orders - GAP Publications House')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-blue-950">My Orders</h1>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-blue-600 hover:text-orange-600 hover:underline">&larr; Back to Shop</a>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-10 text-center">
            <p class="text-lg font-semibold text-slate-700">You haven't placed any orders yet.</p>
            <a href="{{ route('home') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold">Shop Now</a>
        </div>
    @else
        <div class="space-y-5">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <span class="text-xs text-slate-400 uppercase font-bold">Order Number</span>
                            <h3 class="font-extrabold text-slate-900">{{ $order->order_number }}</h3>
                            <span class="text-xs text-slate-500">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                            @if($order->tracking_id || $order->card_last4)
                                <div class="mt-1.5 flex flex-wrap gap-2">
                                    @if($order->tracking_id)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                            Tracking ID: {{ $order->tracking_id }}
                                        </span>
                                    @endif
                                    @if($order->card_last4)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ $order->bank_name ?: 'Card' }} •••• {{ $order->card_last4 }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-blue-50 text-blue-700 border border-blue-200">
                                {{ $order->status }}
                            </span>
                            <span class="text-lg font-extrabold text-blue-950">₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @foreach($order->items as $item)
                            <div class="py-2.5 flex items-center justify-between gap-3 text-sm">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-11 h-11 rounded-lg object-cover bg-slate-100 shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900 truncate">{{ $item->product_name }}</p>
                                        <p class="text-xs text-slate-500">Qty: {{ $item->quantity }} &times; ₹{{ number_format($item->price, 2) }}</p>
                                    </div>
                                </div>
                                <span class="font-bold text-slate-900 whitespace-nowrap shrink-0">₹{{ number_format($item->subtotal, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            @include('partials.pagination', ['paginator' => $orders])
        </div>
    @endif
</div>
@endsection
