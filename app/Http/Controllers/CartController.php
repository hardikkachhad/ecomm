<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\CartStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $rawCart = CartStorage::get($request);
        $cartItems = [];
        $total = 0;

        if (! empty($rawCart)) {
            $products = Product::with('category')
                ->whereIn('id', array_keys($rawCart))
                ->where('is_active', true)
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

                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return view('frontend.cart', compact('cartItems', 'total'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = CartStorage::get($request);

        if (isset($cart[$product->id])) {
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

        return redirect()->route('cart.index')
            ->with('success', "{$product->name} added to your cart.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = CartStorage::get($request);

        if (isset($cart[$product->id])) {
            $qty = $validated['quantity'];
            if ($product->stock > 0 && $qty > $product->stock) {
                $qty = $product->stock;
            }
            $cart[$product->id]['quantity'] = $qty;
            CartStorage::put($request, $cart);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Cart updated.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = CartStorage::get($request);
        unset($cart[$product->id]);
        CartStorage::put($request, $cart);

        return redirect()->route('cart.index')
            ->with('success', "{$product->name} removed from cart.");
    }

    public function clear(Request $request): RedirectResponse
    {
        CartStorage::clear($request);

        return redirect()->route('cart.index')
            ->with('success', 'Cart cleared.');
    }
}
