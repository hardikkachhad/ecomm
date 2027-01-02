<?php

namespace App\Support;

use App\Models\CartItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class CartStorage
{
    public const COOKIE_NAME = 'ecomm_cart';
    public const TOKEN_COOKIE_NAME = 'ecomm_cart_token';
    private const COOKIE_MINUTES = 60 * 24 * 30;

    public static function get(Request $request): array
    {
        CartItem::ensureTableExists();
        self::claimGuestItemsForAuthenticatedUser($request);

        $rows = self::ownerQuery($request)->get();

        if ($rows->isNotEmpty()) {
            $cart = [];
            foreach ($rows as $row) {
                $cart[(int) $row->product_id] = [
                    'product_id' => (int) $row->product_id,
                    'quantity' => max(1, (int) $row->quantity),
                ];
            }
            $request->session()->put('cart', $cart);

            return $cart;
        }

        $legacy = self::readLegacyCart($request);
        if (! empty($legacy)) {
            self::put($request, $legacy);

            return $legacy;
        }

        return [];
    }

    public static function put(Request $request, array $cart): void
    {
        CartItem::ensureTableExists();

        if (empty($cart)) {
            self::clear($request);

            return;
        }

        self::claimGuestItemsForAuthenticatedUser($request);
        $owner = self::ownerAttributes($request);

        $productIds = [];
        foreach ($cart as $productId => $row) {
            $pid = (int) $productId;
            $qty = max(1, (int) ($row['quantity'] ?? 1));
            $productIds[] = $pid;

            CartItem::updateOrCreate(
                array_merge($owner, ['product_id' => $pid]),
                ['quantity' => $qty]
            );
        }

        self::ownerQuery($request)
            ->whereNotIn('product_id', $productIds)
            ->delete();

        $request->session()->put('cart', $cart);
        Cookie::queue(self::COOKIE_NAME, json_encode($cart), self::COOKIE_MINUTES);
    }

    public static function setProductQuantity(Request $request, int $productId, int $quantity): void
    {
        CartItem::ensureTableExists();
        self::claimGuestItemsForAuthenticatedUser($request);

        $qty = max(1, $quantity);
        $owner = self::ownerAttributes($request);

        CartItem::updateOrCreate(
            array_merge($owner, ['product_id' => $productId]),
            ['quantity' => $qty]
        );

        $cart = self::get($request);
        $cart[$productId] = [
            'product_id' => $productId,
            'quantity' => $qty,
        ];
        $request->session()->put('cart', $cart);
        Cookie::queue(self::COOKIE_NAME, json_encode($cart), self::COOKIE_MINUTES);
    }

    public static function getProductQuantity(Request $request, int $productId): ?int
    {
        CartItem::ensureTableExists();
        self::claimGuestItemsForAuthenticatedUser($request);

        $item = self::ownerQuery($request)
            ->where('product_id', $productId)
            ->first();

        return $item ? max(1, (int) $item->quantity) : null;
    }

    public static function clear(Request $request): void
    {
        CartItem::ensureTableExists();
        self::claimGuestItemsForAuthenticatedUser($request);
        self::ownerQuery($request)->delete();

        $request->session()->forget('cart');
        Cookie::queue(Cookie::forget(self::COOKIE_NAME));
    }

    private static function ownerAttributes(Request $request): array
    {
        if (Auth::check()) {
            return ['user_id' => Auth::id()];
        }

        return [
            'user_id' => null,
            'cart_token' => self::resolveToken($request),
        ];
    }

    private static function ownerQuery(Request $request): Builder
    {
        if (Auth::check()) {
            return CartItem::where('user_id', Auth::id());
        }

        $token = self::resolveToken($request);

        return CartItem::whereNull('user_id')->where('cart_token', $token);
    }

    private static function resolveToken(Request $request): string
    {
        $token = $request->session()->get('cart_token')
            ?: $request->cookie(self::TOKEN_COOKIE_NAME);

        if (! is_string($token) || $token === '') {
            $token = Str::random(40);
        }

        $request->session()->put('cart_token', $token);
        Cookie::queue(self::TOKEN_COOKIE_NAME, $token, self::COOKIE_MINUTES);

        return $token;
    }

    private static function claimGuestItemsForAuthenticatedUser(Request $request): void
    {
        if (! Auth::check()) {
            return;
        }

        $token = $request->session()->get('cart_token')
            ?: $request->cookie(self::TOKEN_COOKIE_NAME);

        if (! is_string($token) || $token === '') {
            return;
        }

        $guestItems = CartItem::whereNull('user_id')
            ->where('cart_token', $token)
            ->get();

        foreach ($guestItems as $guestItem) {
            $existing = CartItem::where('user_id', Auth::id())
                ->where('product_id', $guestItem->product_id)
                ->first();

            if ($existing) {
                $existing->update(['quantity' => max($existing->quantity, $guestItem->quantity)]);
                $guestItem->delete();
            } else {
                $guestItem->update(['user_id' => Auth::id()]);
            }
        }
    }

    private static function readLegacyCart(Request $request): array
    {
        $cart = $request->session()->get('cart');

        if (! is_array($cart) || empty($cart)) {
            $rawCookie = $request->cookie(self::COOKIE_NAME);
            if (is_string($rawCookie) && $rawCookie !== '') {
                $decoded = json_decode($rawCookie, true);
                if (is_array($decoded) && ! empty($decoded)) {
                    $cart = $decoded;
                }
            }
        }

        return is_array($cart) ? $cart : [];
    }
}
