@extends('layouts.admin')

@section('title', 'Admin Dashboard - EcommShop')
@section('header', 'Dashboard Overview')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
    <a href="{{ auth()->user()->can('manage categories') ? route('admin.categories.index') : '#' }}"
       class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-indigo-300 hover:shadow transition block">
        <span class="text-xs font-bold uppercase text-slate-400">Categories</span>
        <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['categories'] }}</p>
    </a>
    <a href="{{ auth()->user()->can('manage products') ? route('admin.products.index') : '#' }}"
       class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-indigo-300 hover:shadow transition block">
        <span class="text-xs font-bold uppercase text-slate-400">Products</span>
        <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['products'] }}</p>
    </a>
    <a href="{{ auth()->user()->can('manage orders') ? route('admin.orders.index') : '#' }}"
       class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-indigo-300 hover:shadow transition block">
        <span class="text-xs font-bold uppercase text-slate-400">Total Orders</span>
        <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $stats['orders'] }}</p>
    </a>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <span class="text-xs font-bold uppercase text-slate-400">Items Purchased</span>
        <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['items_sold'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <span class="text-xs font-bold uppercase text-slate-400">Total Revenue</span>
        <p class="text-3xl font-extrabold text-slate-900 mt-1">₹{{ number_format($stats['revenue'], 2) }}</p>
    </div>
</div>

<!-- Recently Purchased Products -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-lg font-bold text-slate-900">Recently Purchased Products</h2>
        @can('manage orders')
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">View All Orders &rarr;</a>
        @endcan
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Product</th>
                    <th class="px-6 py-3">Order #</th>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Qty</th>
                    <th class="px-6 py-3">Price</th>
                    <th class="px-6 py-3">Subtotal</th>
                    <th class="px-6 py-3">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentPurchasedItems as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-10 h-10 rounded-lg object-cover bg-slate-100">
                                <span class="font-semibold text-slate-900">{{ $item->product_name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-3 font-semibold text-indigo-600">
                            @can('manage orders')
                                <a href="{{ route('admin.orders.show', $item->order) }}" class="hover:underline">
                                    {{ $item->order->order_number }}
                                </a>
                            @else
                                <span>{{ $item->order->order_number }}</span>
                            @endcan
                        </td>
                        <td class="px-6 py-3">
                            <span class="font-medium text-slate-800">{{ $item->order->customer_name }}</span>
                            <span class="block text-xs text-slate-400">{{ $item->order->customer_email }}</span>
                        </td>
                        <td class="px-6 py-3 font-semibold">{{ $item->quantity }}</td>
                        <td class="px-6 py-3">₹{{ number_format($item->price, 2) }}</td>
                        <td class="px-6 py-3 font-bold text-slate-900">₹{{ number_format($item->subtotal, 2) }}</td>
                        <td class="px-6 py-3 text-slate-500">{{ $item->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-500">No products have been purchased yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
