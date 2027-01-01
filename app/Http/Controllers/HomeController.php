<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount(['products' => function ($query) {
            $query->where('is_active', true);
        }])->orderBy('name')->get();

        $activeCategorySlug = $request->query('category');
        $search = trim((string) $request->query('search', ''));

        $productsQuery = Product::with('category')
            ->where('is_active', true)
            ->latest();

        if ($activeCategorySlug) {
            $productsQuery->whereHas('category', function ($query) use ($activeCategorySlug) {
                $query->where('slug', $activeCategorySlug);
            });
        }

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $productsQuery->paginate(6)->withQueryString();

        // Slider showcases top latest active products alongside curated headlines
        $sliderProducts = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.home', compact(
            'categories',
            'products',
            'sliderProducts',
            'activeCategorySlug',
            'search'
        ));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');
        $relatedProducts = Product::with('category')
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.product-detail', compact('product', 'relatedProducts'));
    }
}
