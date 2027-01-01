@extends('layouts.admin')

@section('title', 'Add Product - Admin | GAP Publications House')
@section('header', 'Add New Product')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    @if($categories->isEmpty())
        <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800 mb-4">
            Please <a href="{{ route('admin.categories.create') }}" class="font-bold underline">create or activate a category first</a> before adding a product.
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-1">Category</label>
                <select id="category_id" name="category_id" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Product Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                       placeholder="e.g. Wireless Headphones"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="price" class="block text-sm font-semibold text-slate-700 mb-1">Price (₹)</label>
                <input id="price" type="number" step="0.01" min="0.01" name="price" value="{{ old('price') }}" required
                       placeholder="e.g. 1499.00"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label for="stock" class="block text-sm font-semibold text-slate-700 mb-1">Stock Quantity</label>
                <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', 10) }}" required
                       placeholder="e.g. 25"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700 mb-1">Product Details / Description</label>
            <style>
                .ck-editor__editable_inline { min-height: 180px; }
                .ck.ck-powered-by, .ck.ck-powered-by-balloon { display: none !important; }
            </style>
            <textarea id="description" name="description" rows="4"
                      placeholder="Enter product features, material, and details..."
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500 outline-none">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="image" class="block text-sm font-semibold text-slate-700 mb-1">Product Image</label>
            <input id="image" type="file" name="image" accept="image/*" required
                   class="w-full px-4 py-2 rounded-xl border border-slate-300 bg-slate-50 text-sm">
            <p class="text-xs text-slate-400 mt-1">Supported: JPG, PNG, WEBP, GIF, SVG (max 4MB).</p>
        </div>

        <div class="flex items-center gap-2">
            <input id="is_active" type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <label for="is_active" class="text-sm font-semibold text-slate-700">Show product on storefront</label>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm transition">
                Save Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const el = document.getElementById('description');
        if (el && typeof window.ClassicEditor !== 'undefined') {
            window.ClassicEditor.create(el, {
                placeholder: 'Enter product features, material, and details...',
            }).catch(() => {});
        }
    });
</script>
@endpush
