<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        Category::ensureStatusColumnExists();

        $search = trim((string) $request->query('search', ''));
        $allowedSorts = ['id', 'name', 'products_count', 'is_active', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'id';
        $dir = $request->query('dir') === 'asc' ? 'asc' : 'desc';
        $perPage = in_array((int) $request->query('per_page'), [5, 10, 25, 50], true) ? (int) $request->query('per_page') : 5;

        $categories = Category::withCount('products')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy($sort, $dir)
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        Category::ensureStatusColumnExists();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Category::uniqueSlug($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $category->loadCount('products');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Category created successfully.',
                'category' => $this->serializeCategory($category),
            ], 201);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): JsonResponse|RedirectResponse
    {
        Category::ensureStatusColumnExists();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Category::uniqueSlug($validated['name'], $category->id),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $category->loadCount('products');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Category updated successfully.',
                'category' => $this->serializeCategory($category),
            ]);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function toggleStatus(Request $request, Category $category): JsonResponse|RedirectResponse
    {
        Category::ensureStatusColumnExists();

        $category->update(['is_active' => ! $category->is_active]);
        $category->loadCount('products');
        $statusLabel = $category->is_active ? 'Active' : 'Inactive';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Category '{$category->name}' marked as {$statusLabel}.",
                'category' => $this->serializeCategory($category),
            ]);
        }

        return back()->with('success', "Category marked as {$statusLabel}.");
    }

    public function destroy(Request $request, Category $category): JsonResponse|RedirectResponse
    {
        $category->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Category deleted successfully.',
            ]);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    private function serializeCategory(Category $category): array
    {
        return [
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description ?? '',
            'products_count' => $category->products_count ?? 0,
            'is_active' => (bool) $category->is_active,
            'update_url' => route('admin.categories.update', $category),
            'delete_url' => route('admin.categories.destroy', $category),
            'toggle_url' => route('admin.categories.toggle-status', $category),
        ];
    }
}
