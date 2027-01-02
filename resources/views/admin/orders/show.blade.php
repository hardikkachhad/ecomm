@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number . ' - Admin | GAP Publications House')
@section('header', 'Order ' . $order->order_number)

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-blue-600 hover:text-orange-600 hover:underline">&larr; Back to All Orders</a>

        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 w-full sm:w-auto">
            @csrf
            @method('PATCH')
            <input type="text" name="tracking_id" value="{{ old('tracking_id', $order->tracking_id) }}"
                   placeholder="Tracking ID (auto if empty)"
                   class="w-full sm:w-auto px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            <select id="status" name="status"
                    class="w-full sm:w-auto px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm font-bold focus:ring-2 focus:ring-blue-500 outline-none">
                @foreach(['pending' => 'Pending', 'processing' => 'Processing', 'completed' => 'Completed (Success)', 'cancelled' => 'Cancelled'] as $value => $label)
                    <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold">
                Update &amp; Notify
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6 text-sm">
        <div class="min-w-0">
            <h3 class="text-xs font-bold uppercase text-slate-400 mb-2">Customer Details</h3>
            <p class="font-bold text-slate-900 text-base break-words">{{ $order->customer_name }}</p>
            <p class="text-slate-600 break-words">{{ $order->customer_email }}</p>
            <p class="text-slate-600 mt-1">Phone: {{ $order->phone }}</p>
        </div>
        <div>
            <h3 class="text-xs font-bold uppercase text-slate-400 mb-2">Shipping Address</h3>
            <p class="text-slate-700 whitespace-pre-line">{{ $order->shipping_address }}</p>
            <p class="text-xs text-slate-400 mt-2">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
            @if($order->tracking_id)
                <p class="mt-2">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                        Tracking ID: {{ $order->tracking_id }}
                    </span>
                </p>
            @endif
        </div>
        <div>
            <h3 class="text-xs font-bold uppercase text-slate-400 mb-2">Payment Details</h3>
            <p class="font-bold text-slate-900">{{ $order->bank_name ?: 'Bank Card' }}</p>
            @if($order->card_holder)
                <p class="text-slate-600">{{ $order->card_holder }}</p>
            @endif
            <p class="text-slate-500 mt-1">
                {{ $order->card_last4 ? 'Card •••• ' . $order->card_last4 : 'Paid' }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900">Purchased Products</h2>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach($order->items as $item)
                <div class="px-4 sm:px-6 py-4 flex items-center justify-between gap-3 sm:gap-4">
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl object-cover bg-slate-100 shrink-0">
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 break-words">{{ $item->product_name }}</p>
                            <p class="text-xs sm:text-sm text-slate-500">₹{{ number_format($item->price, 2) }} &times; {{ $item->quantity }}</p>
                        </div>
                    </div>
                    <span class="font-extrabold text-slate-900 text-sm sm:text-base whitespace-nowrap shrink-0">₹{{ number_format($item->subtotal, 2) }}</span>
                </div>
            @endforeach
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
            <span class="font-bold text-slate-700">Order Total</span>
            <span class="text-2xl font-extrabold text-blue-600">₹{{ number_format($order->total_amount, 2) }}</span>
        </div>
    </div>
</div>
@endsection
