@extends('layouts.admin')

@section('title', 'Dashboard - Admin | GAP Publications House')
@section('header', 'Dashboard Overview')

@section('content')
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
    <a href="{{ auth()->user()->can('manage categories') ? route('admin.categories.index') : '#' }}"
       class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm hover:border-blue-400 hover:shadow-md transition block">
        <span class="text-[11px] sm:text-xs font-bold uppercase text-slate-400">Categories</span>
        <p class="text-2xl sm:text-3xl font-extrabold text-blue-950 mt-1">{{ $stats['categories'] }}</p>
    </a>
    <a href="{{ auth()->user()->can('manage products') ? route('admin.products.index') : '#' }}"
       class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm hover:border-orange-400 hover:shadow-md transition block">
        <span class="text-[11px] sm:text-xs font-bold uppercase text-slate-400">Products</span>
        <p class="text-2xl sm:text-3xl font-extrabold text-blue-950 mt-1">{{ $stats['products'] }}</p>
    </a>
    <a href="{{ auth()->user()->can('manage orders') ? route('admin.orders.index') : '#' }}"
       class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm hover:border-blue-400 hover:shadow-md transition block">
        <span class="text-[11px] sm:text-xs font-bold uppercase text-slate-400">Total Orders</span>
        <p class="text-2xl sm:text-3xl font-extrabold text-blue-600 mt-1">{{ $stats['orders'] }}</p>
    </a>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm">
        <span class="text-[11px] sm:text-xs font-bold uppercase text-slate-400">Items Purchased</span>
        <p class="text-2xl sm:text-3xl font-extrabold text-orange-500 mt-1">{{ $stats['items_sold'] }}</p>
    </div>
    <div class="col-span-2 sm:col-span-1 bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm min-w-0">
        <span class="text-[11px] sm:text-xs font-bold uppercase text-slate-400">Total Revenue</span>
        <p class="text-xl sm:text-2xl xl:text-3xl font-extrabold text-blue-950 mt-1 break-words">₹{{ number_format($stats['revenue'], 2) }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-lg font-bold text-slate-900">Recently Purchased Products</h2>
        @can('manage orders')
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700 hover:underline">View All Orders &rarr;</a>
        @endcan
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs whitespace-nowrap">
                <tr>
                    <th class="px-4 py-3">Product</th>
                    <th class="px-4 py-3">Order #</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Qty</th>
                    <th class="px-4 py-3">Price</th>
                    <th class="px-4 py-3">Subtotal</th>
                    <th class="px-4 py-3">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentPurchasedItems as $item)
                    <tr class="hover:bg-slate-50 align-middle">
                        <td class="px-4 py-3 min-w-[180px]">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-10 h-10 rounded-lg object-cover bg-slate-100 shrink-0">
                                <span class="font-semibold text-slate-900">{{ $item->product_name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-semibold text-blue-600 whitespace-nowrap">
                            @can('manage orders')
                                <a href="{{ route('admin.orders.show', $item->order) }}" class="hover:underline">
                                    {{ $item->order->order_number }}
                                </a>
                            @else
                                <span>{{ $item->order->order_number }}</span>
                            @endcan
                        </td>
                        <td class="px-4 py-3 min-w-[160px]">
                            <span class="font-medium text-slate-800 block">{{ $item->order->customer_name }}</span>
                            <span class="block text-xs text-slate-400 break-words">{{ $item->order->customer_email }}</span>
                        </td>
                        <td class="px-4 py-3 font-semibold whitespace-nowrap">{{ $item->quantity }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">₹{{ number_format($item->price, 2) }}</td>
                        <td class="px-4 py-3 font-bold text-slate-900 whitespace-nowrap">₹{{ number_format($item->subtotal, 2) }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $item->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-500">No products have been purchased yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
