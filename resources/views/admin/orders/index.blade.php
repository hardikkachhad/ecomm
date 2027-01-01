@extends('layouts.admin')

@section('title', 'Purchased Orders - Admin | GAP Publications House')
@section('header', 'Purchased Products & Orders')

@section('content')
@include('admin.partials.table-toolbar', [
    'action' => route('admin.orders.index'),
    'searchPlaceholder' => 'Search by order #, tracking ID, customer, email, or product...',
    'sortOptions' => [
        'id' => 'Latest Order',
        'order_number' => 'Order Number',
        'customer_name' => 'Customer Name',
        'total_amount' => 'Total Amount',
        'status' => 'Status',
        'created_at' => 'Order Date',
    ],
    'defaultSort' => 'id',
    'defaultDir' => 'desc',
])

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
        <h2 class="text-base font-extrabold text-slate-900">Customer Orders</h2>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/70">{{ $orders->total() }} Orders</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs whitespace-nowrap">
                <tr>
                    <th class="px-4 py-3">Order #</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Purchased Products</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3 text-right">Details</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                    <tr class="hover:bg-slate-50 align-top">
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="font-bold text-blue-600 block">{{ $order->order_number }}</span>
                            @if($order->tracking_id)
                                <span class="inline-block mt-1 px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-xs font-bold">
                                    {{ $order->tracking_id }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-4 min-w-[160px]">
                            <p class="font-semibold text-slate-900">{{ $order->customer_name }}</p>
                            <p class="text-xs text-slate-500 break-words">{{ $order->customer_email }}</p>
                            <p class="text-xs text-slate-400">{{ $order->phone }}</p>
                        </td>
                        <td class="px-4 py-4 min-w-[200px]">
                            <div class="space-y-2">
                                @foreach($order->items as $item)
                                    <div class="flex items-center gap-2.5">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-9 h-9 rounded-lg object-cover bg-slate-100 shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-800">{{ $item->product_name }}</p>
                                            <p class="text-xs text-slate-500">Qty: {{ $item->quantity }} &times; ₹{{ number_format($item->price, 2) }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-4 py-4 font-extrabold text-slate-900 whitespace-nowrap">₹{{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-4 py-4 min-w-[155px]">
                            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold uppercase focus:ring-2 focus:ring-blue-500 outline-none">
                                    @foreach(['pending' => 'Pending', 'processing' => 'Processing', 'completed' => 'Completed (Success)', 'cancelled' => 'Cancelled'] as $value => $label)
                                        <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                            @if($order->status !== 'completed')
                                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="mt-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold whitespace-nowrap">
                                        Mark Success &amp; Email
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-xs text-slate-500 whitespace-nowrap">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="inline-block px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold text-xs">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-500">No orders placed yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    @include('partials.pagination', ['paginator' => $orders])
</div>
@endsection
