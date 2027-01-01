@extends('layouts.admin')

@section('title', 'Edit Category - Admin')
@section('header', 'Edit Category')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Category Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required
                   placeholder="e.g. Electronics, Fashion, Home"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700 mb-1">Description (Optional)</label>
            <textarea id="description" name="description" rows="4"
                      placeholder="Enter category description..."
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm transition">
                Update Category
            </button>
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
