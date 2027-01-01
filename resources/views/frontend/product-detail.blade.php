@extends('layouts.app')

@section('title', $product->name . ' - EcommShop')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <nav class="text-sm text-slate-500 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
        <span>/</span>
        @if($product->category)
            <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="hover:text-indigo-600">{{ $product->category->name }}</a>
            <span>/</span>
        @endif
        <span class="text-slate-900 font-semibold">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-2">
        <div class="bg-slate-100 flex items-center justify-center p-8">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full max-h-[420px] object-contain rounded-2xl">
        </div>

        <div class="p-8 lg:p-12 flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                @if($product->category)
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">
                        {{ $product->category->name }}
                    </span>
                @endif
                <h1 class="text-3xl font-extrabold text-slate-900">{{ $product->name }}</h1>
                <p class="text-3xl font-extrabold text-indigo-600">₹{{ number_format($product->price, 2) }}</p>
                <p class="text-slate-600 leading-relaxed">
                    {{ $product->description ?: 'Crafted with high attention to quality and everyday durability.' }}
                </p>
                <div class="text-sm font-semibold {{ $product->stock > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                    {{ $product->stock > 0 ? "In Stock ({$product->stock} available)" : 'Currently Out of Stock' }}
                </div>
            </div>

            <form action="{{ route('cart.add', $product) }}" method="POST" class="pt-6 border-t border-slate-100 space-y-4">
                @csrf
                <div class="flex items-center gap-4">
                    <label for="quantity" class="text-sm font-semibold text-slate-700">Quantity:</label>
                    <input id="quantity" type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}"
                           placeholder="Qty"
                           class="w-24 px-3 py-2 rounded-xl border border-slate-300 text-center font-semibold focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit"
                            @disabled($product->stock <= 0)
                            class="flex-1 py-3.5 px-6 rounded-xl font-bold text-white shadow-sm transition {{ $product->stock > 0 ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-slate-300 cursor-not-allowed' }}">
                        Add to Cart &amp; View Cart
                    </button>
                    <a href="{{ route('home') }}" class="py-3.5 px-6 rounded-xl border border-slate-200 font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Continue Shopping
                    </a>
                </div>
            </form>
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
        <div class="mt-14">
            <h2 class="text-2xl font-extrabold text-slate-900 mb-6">Related Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                        <a href="{{ route('products.show', $related->slug) }}" class="block aspect-[4/3] bg-slate-100">
                            <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="w-full h-full object-cover">
                        </a>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <a href="{{ route('products.show', $related->slug) }}" class="font-bold text-slate-900 hover:text-indigo-600 line-clamp-1">
                                {{ $related->name }}
                            </a>
                            <div class="mt-3 flex items-center justify-between">
                                <span class="font-extrabold text-indigo-600">₹{{ number_format($related->price, 2) }}</span>
                                <form action="{{ route('cart.add', $related) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700">
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
