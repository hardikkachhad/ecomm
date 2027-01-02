<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\CartStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        return $this->browse($request);
    }

    public function category(Request $request, Category $category): JsonResponse|View
    {
        abort_unless($category->is_active, 404);

        return $this->browse($request, $category);
    }

    private function browse(Request $request, ?Category $routeCategory = null): JsonResponse|View
    {
        $requestedCategorySlug = $routeCategory?->slug
            ?? (trim((string) $request->query('category', '')) ?: null);
        $search = trim((string) $request->query('search', ''));
        $activeCategorySlug = $search === '' ? $requestedCategorySlug : null;
        $showCategorySections = $routeCategory === null
            && $requestedCategorySlug === null
            && $search === '';

        $categoriesQuery = Category::where('is_active', true)
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }]);

        if (! $request->expectsJson()) {
            $categoriesQuery->with([
                'products' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderByDesc('id')
                        ->limit(4);
                },
                'products.category',
            ]);
        }

        $categories = $categoriesQuery->orderBy('name')->get();
        $categorySections = ! $request->expectsJson() ? $categories : collect();
        $selectedCategory = $activeCategorySlug
            ? $categories->firstWhere('slug', $activeCategorySlug)
            : null;

        $productsQuery = Product::with('category')
            ->where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->orderBy('sort_order')
            ->orderByDesc('id');

        if ($activeCategorySlug && $search === '') {
            $productsQuery->whereHas('category', function ($query) use ($activeCategorySlug) {
                $query->where('slug', $activeCategorySlug)->where('is_active', true);
            });
        }

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($showCategorySections) {
            $productsQuery->take(4);
        }

        $products = $productsQuery->get();

        $matchedCategoryNames = $products->pluck('category.name')->filter()->unique()->values();
        $sectionHeading = $selectedCategory
            ? $selectedCategory->name
            : ($search !== ''
                ? ($matchedCategoryNames->isNotEmpty() ? $matchedCategoryNames->join(', ') : 'Featured Products')
                : 'Featured Products');

        if ($request->expectsJson()) {
            $items = $products->take(8)->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'category' => $p->category?->name ?? 'General',
                'formatted_price' => '₹' . number_format((float) $p->price, 2),
                'image_url' => $p->image_url,
                'stock' => (int) $p->stock,
            ])->values();

            if ($request->boolean('live_search')) {
                return response()->json(['items' => $items]);
            }

            return response()->json([
                'heading' => $sectionHeading,
                'category_slug' => $search !== '' ? '' : ($activeCategorySlug ?? ''),
                'search' => $search,
                'html' => view('frontend.partials.product-cards', compact('products'))->render(),
                'items' => $items,
            ]);
        }

        $sliderProducts = $showCategorySections
            ? $products
            : Product::with('category')
                ->where('is_active', true)
                ->whereHas('category', fn ($q) => $q->where('is_active', true))
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->take(4)
                ->get();

        return view('frontend.home', compact(
            'categories',
            'selectedCategory',
            'sectionHeading',
            'products',
            'sliderProducts',
            'activeCategorySlug',
            'search',
            'categorySections',
            'showCategorySections'
        ));
    }

    public function show(Request $request, Product $product): View
    {
        $product->load('category');
        abort_unless($product->is_active && ($product->category?->is_active ?? false), 404);

        $savedQuantity = CartStorage::getProductQuantity($request, $product->id);
        $maxStock = max(1, (int) $product->stock);
        $initialQuantity = $savedQuantity ? min(max(1, $savedQuantity), $maxStock) : 1;

        $relatedProducts = Product::with('category')
            ->where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.product-detail', compact('product', 'relatedProducts', 'initialQuantity'));
    }

    public function showInCategory(Request $request, Category $category, Product $product): View
    {
        abort_unless($category->is_active && (int) $product->category_id === (int) $category->id, 404);

        return $this->show($request, $product);
    }
}
