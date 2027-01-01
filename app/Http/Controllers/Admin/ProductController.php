<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        Category::ensureStatusColumnExists();
        Product::ensureSortOrderColumnExists();

        $search = trim((string) $request->query('search', ''));
        $allowedSorts = ['sort_order', 'id', 'name', 'price', 'stock', 'is_active', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'sort_order';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';
        $perPage = in_array((int) $request->query('per_page'), [5, 10, 25, 50], true) ? (int) $request->query('per_page') : 10;

        $products = Product::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy($sort, $dir)
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        Category::ensureStatusColumnExists();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        Category::ensureStatusColumnExists();
        Product::ensureSortOrderColumnExists();

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($q) => $q->where('is_active', true)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:20000'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'category_id.exists' => 'Please select an active category.',
        ]);

        $imagePath = $this->storeProductImage($request->file('image'));

        $product = DB::transaction(function () use ($validated, $request, $imagePath) {
            Product::query()->increment('sort_order');

            return Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => Product::uniqueSlug($validated['name']),
                'description' => $this->sanitizeDescription($validated['description'] ?? null),
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'image' => $imagePath,
                'is_active' => $request->boolean('is_active'),
                'sort_order' => 1,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Product created successfully and is now visible on the storefront.',
                'product' => $this->serializeProduct($product),
            ], 201);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully and is now visible on the storefront.');
    }

    public function edit(Product $product): View
    {
        Category::ensureStatusColumnExists();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:20000'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            $this->deleteLocalImage($product->image);
            $imagePath = $this->storeProductImage($request->file('image'));
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Product::uniqueSlug($validated['name'], $product->id),
            'description' => $this->sanitizeDescription($validated['description'] ?? null),
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Product updated successfully.',
                'product' => $this->serializeProduct($product),
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function toggleStatus(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);
        $statusLabel = $product->is_active ? 'Active' : 'Inactive';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Product '{$product->name}' marked as {$statusLabel}.",
                'product' => $this->serializeProduct($product),
            ]);
        }

        return back()->with('success', "Product marked as {$statusLabel}.");
    }

    public function reorder(Request $request): JsonResponse
    {
        Product::ensureSortOrderColumnExists();

        $validated = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['integer', 'exists:products,id'],
            'offset' => ['nullable', 'integer', 'min:0'],
        ]);

        $offset = (int) ($validated['offset'] ?? 0);

        DB::transaction(function () use ($validated, $offset): void {
            foreach ($validated['ordered_ids'] as $index => $id) {
                Product::where('id', $id)->update(['sort_order' => $offset + $index + 1]);
            }
        });

        return response()->json([
            'message' => 'Product display order updated! Top 4 active products now show in the storefront slider.',
        ]);
    }

    public function destroy(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $this->deleteLocalImage($product->image);
        $product->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Product deleted successfully.',
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    private function sanitizeDescription(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }

        $cleaned = trim(strip_tags($html, '<p><br><b><strong><i><em><u><s><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote><a><table><thead><tbody><tr><th><td>'));

        return $cleaned !== '' ? $cleaned : null;
    }

    private function serializeProduct(Product $product): array
    {
        $product->load('category');

        return [
            'id' => $product->id,
            'category_id' => $product->category_id,
            'category_name' => $product->category?->name ?? '-',
            'name' => $product->name,
            'description' => $product->description ?? '',
            'price' => number_format((float) $product->price, 2, '.', ''),
            'formatted_price' => '₹' . number_format((float) $product->price, 2),
            'stock' => $product->stock,
            'sort_order' => (int) ($product->sort_order ?? 0),
            'is_active' => (bool) $product->is_active,
            'image_url' => $product->image_url,
            'update_url' => route('admin.products.update', $product),
            'delete_url' => route('admin.products.destroy', $product),
            'toggle_url' => route('admin.products.toggle-status', $product),
        ];
    }

    private function storeProductImage(UploadedFile $file): string
    {
        $directory = public_path('uploads/products');
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'uploads/products/' . $filename;
    }

    private function deleteLocalImage(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://', 'data:'])) {
            return;
        }

        // Preserve bundled demo SVGs if re-seeding
        $demoImages = [
            'uploads/products/headphones.svg',
            'uploads/products/watch.svg',
            'uploads/products/sneakers.svg',
            'uploads/products/sunglasses.svg',
            'uploads/products/backpack.svg',
            'uploads/products/lamp.svg',
        ];
        if (in_array($path, $demoImages, true)) {
            return;
        }

        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
