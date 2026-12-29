<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class CartStorage
{
    public const COOKIE_NAME = 'ecomm_cart';
    private const COOKIE_MINUTES = 60 * 24 * 30; // 30 days

    /**
     * Read the cart from session, falling back to the persistent encrypted cookie.
     */
    public static function get(Request $request): array
    {
        $cart = $request->session()->get('cart');

        if (! is_array($cart) || empty($cart)) {
            $rawCookie = $request->cookie(self::COOKIE_NAME);
            if (is_string($rawCookie) && $rawCookie !== '') {
                $decoded = json_decode($rawCookie, true);
                if (is_array($decoded) && ! empty($decoded)) {
                    $cart = $decoded;
                    $request->session()->put('cart', $cart);
                }
            }
        }

        return is_array($cart) ? $cart : [];
    }

    /**
     * Persist the cart in both session and a 30-day encrypted cookie.
     */
    public static function put(Request $request, array $cart): void
    {
        if (empty($cart)) {
            self::clear($request);

            return;
        }

        $request->session()->put('cart', $cart);
        Cookie::queue(self::COOKIE_NAME, json_encode($cart), self::COOKIE_MINUTES);
    }

    /**
     * Clear the cart only when the user explicitly removes items or clears the cart.
     */
    public static function clear(Request $request): void
    {
        $request->session()->forget('cart');
        Cookie::queue(Cookie::forget(self::COOKIE_NAME));
    }
}
