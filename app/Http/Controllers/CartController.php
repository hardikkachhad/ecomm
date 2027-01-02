<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\CartStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $summary = $this->buildCartSummary($request);

        return view('frontend.cart', [
            'cartItems' => $summary['items'],
            'total' => $summary['total'],
        ]);
    }

    public function add(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        Category::ensureStatusColumnExists();
        $product->load('category');
        abort_unless($product->is_active && ($product->category?->is_active ?? false), 404);
        abort_if($product->stock <= 0, 422, 'This product is currently out of stock.');

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $quantity = max(1, (int) ($validated['quantity'] ?? 1));
        $cart = CartStorage::get($request);

        if ($request->input('mode') === 'set') {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
            ];
        } elseif (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
            ];
        }

        if ($product->stock > 0 && $cart[$product->id]['quantity'] > $product->stock) {
            $cart[$product->id]['quantity'] = $product->stock;
        }

        CartStorage::put($request, $cart);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$product->name} added to your cart.",
                'quantity' => $cart[$product->id]['quantity'],
                'cart_count' => collect($cart)->sum('quantity'),
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', "{$product->name} added to your cart.");
    }

    public function syncQuantity(Request $request, Product $product): JsonResponse
    {
        Category::ensureStatusColumnExists();
        $product->load('category');
        abort_unless($product->is_active && ($product->category?->is_active ?? false), 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $qty = (int) $validated['quantity'];
        if ($product->stock > 0 && $qty > $product->stock) {
            $qty = (int) $product->stock;
        }

        CartStorage::setProductQuantity($request, $product->id, $qty);
        $cart = CartStorage::get($request);

        return response()->json([
            'message' => 'Quantity updated.',
            'quantity' => $qty,
            'total_formatted' => '₹' . number_format((float) $product->price * $qty, 2),
            'cart_count' => collect($cart)->sum('quantity'),
        ]);
    }

    public function update(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = CartStorage::get($request);
        $qty = $validated['quantity'];

        if (isset($cart[$product->id])) {
            if ($product->stock > 0 && $qty > $product->stock) {
                $qty = $product->stock;
            }
            $cart[$product->id]['quantity'] = $qty;
            CartStorage::put($request, $cart);
        }

        if ($request->expectsJson()) {
            $summary = $this->buildCartSummary($request);
            $itemSubtotal = (float) $product->price * $qty;

            return response()->json([
                'message' => 'Cart quantity updated.',
                'quantity' => $qty,
                'item_subtotal_formatted' => '₹' . number_format($itemSubtotal, 2),
                'total_formatted' => '₹' . number_format($summary['total'], 2),
                'cart_count' => $summary['count'],
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Cart updated.');
    }

    public function remove(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $cart = CartStorage::get($request);
        unset($cart[$product->id]);
        CartStorage::put($request, $cart);

        if ($request->expectsJson()) {
            $summary = $this->buildCartSummary($request);

            return response()->json([
                'message' => "{$product->name} removed from cart.",
                'total_formatted' => '₹' . number_format($summary['total'], 2),
                'cart_count' => $summary['count'],
                'is_empty' => empty($summary['items']),
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', "{$product->name} removed from cart.");
    }

    public function clear(Request $request): JsonResponse|RedirectResponse
    {
        CartStorage::clear($request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Cart cleared.',
                'cart_count' => 0,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Cart cleared.');
    }

    private function buildCartSummary(Request $request): array
    {
        $rawCart = CartStorage::get($request);
        $items = [];
        $total = 0.0;
        $count = 0;

        if (! empty($rawCart)) {
            Category::ensureStatusColumnExists();
            $products = Product::with('category')
                ->whereIn('id', array_keys($rawCart))
                ->where('is_active', true)
                ->whereHas('category', fn ($q) => $q->where('is_active', true))
                ->get()
                ->keyBy('id');

            foreach ($rawCart as $productId => $item) {
                $product = $products->get((int) $productId);
                if (! $product) {
                    continue;
                }

                $quantity = max(1, (int) ($item['quantity'] ?? 1));
                $subtotal = (float) $product->price * $quantity;
                $total += $subtotal;
                $count += $quantity;

                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return [
            'items' => $items,
            'total' => $total,
            'count' => $count,
        ];
    }
}
