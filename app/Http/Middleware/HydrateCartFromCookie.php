<?php

namespace App\Http\Middleware;

use App\Support\CartStorage;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HydrateCartFromCookie
{
    /**
     * Restore the cart into the session from the persistent cookie when needed.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->hasSession()) {
            CartStorage::get($request);
        }

        return $next($request);
    }
}
