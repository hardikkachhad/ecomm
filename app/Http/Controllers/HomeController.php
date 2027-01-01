<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        Category::ensureStatusColumnExists();
        Product::ensureSortOrderColumnExists();

        $categories = Category::where('is_active', true)
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('name')
            ->get();

        $activeCategorySlug = trim((string) $request->query('category', '')) ?: null;
        $selectedCategory = $activeCategorySlug
            ? $categories->firstWhere('slug', $activeCategorySlug)
            : null;
        $search = trim((string) $request->query('search', ''));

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

        if (! $activeCategorySlug && $search === '') {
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
                'url' => route('products.show', $p->slug),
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

        $sliderProducts = Product::with('category')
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
            'search'
        ));
    }

    public function show(Product $product): View
    {
        Category::ensureStatusColumnExists();
        $product->load('category');
        abort_unless($product->is_active && ($product->category?->is_active ?? false), 404);

        $relatedProducts = Product::with('category')
            ->where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.product-detail', compact('product', 'relatedProducts'));
    }
}
