@extends('layouts.admin')

@section('title', 'Purchased Orders - Admin')
@section('header', 'Purchased Products & Orders')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100">
        <p class="text-sm text-slate-500">All customer orders and purchased products are listed below.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Order #</th>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Purchased Products</th>
                    <th class="px-6 py-3">Total</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Date</th>
                    <th class="px-6 py-3 text-right">Details</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                    <tr class="hover:bg-slate-50 align-top">
                        <td class="px-6 py-4 font-bold text-indigo-600 whitespace-nowrap">{{ $order->order_number }}</td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-900">{{ $order->customer_name }}</p>
                            <p class="text-xs text-slate-500">{{ $order->customer_email }}</p>
                            <p class="text-xs text-slate-400">{{ $order->phone }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <div class="space-y-2">
                                @foreach($order->items as $item)
                                    <div class="flex items-center gap-2.5">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-9 h-9 rounded-lg object-cover bg-slate-100 shrink-0">
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $item->product_name }}</p>
                                            <p class="text-xs text-slate-500">Qty: {{ $item->quantity }} &times; ₹{{ number_format($item->price, 2) }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4 font-extrabold text-slate-900 whitespace-nowrap">₹{{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold uppercase focus:ring-2 focus:ring-indigo-500 outline-none">
                                    @foreach(['pending', 'processing', 'completed', 'cancelled'] as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold text-xs">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-500">No orders placed yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    {{ $orders->links() }}
</div>
@endsection
