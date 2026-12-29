@extends('layouts.admin')

@section('title', 'Categories CRUD - Admin')
@section('header', 'Categories')

@section('content')
<div class="flex items-center justify-between">
    <p class="text-sm text-slate-500">Create, edit, or delete store categories.</p>
    <a href="{{ route('admin.categories.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm transition">
        + Add Category
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Slug</th>
                    <th class="px-6 py-3">Products</th>
                    <th class="px-6 py-3">Description</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($categories as $category)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 text-slate-500">#{{ $category->id }}</td>
                        <td class="px-6 py-3 font-bold text-slate-900">{{ $category->name }}</td>
                        <td class="px-6 py-3 text-slate-500">{{ $category->slug }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">
                                {{ $category->products_count }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-slate-500 max-w-xs truncate">{{ $category->description ?: '-' }}</td>
                        <td class="px-6 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs">
                                Edit
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this category and its products?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">No categories found. Click "+ Add Category" to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    {{ $categories->links() }}
</div>
@endsection
