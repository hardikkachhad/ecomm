<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            \App\Http\Middleware\HydrateCartFromCookie::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'logout',
        ]);

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $renderDenied = function (Request $request) {
            $message = 'This page is not accessible. You do not have permission to access this page.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            $user = $request->user();
            if ($user && method_exists($user, 'canAccessAdminPanel') && $user->canAccessAdminPanel()) {
                $targetRoute = $user->firstAdminRoute();
                if ($request->route()?->getName() !== $targetRoute) {
                    return redirect()->route($targetRoute)->with('error', $message);
                }
            }

            return redirect()->route('home')->with('error', $message);
        };

        $exceptions->render(function (UnauthorizedException $e, Request $request) use ($renderDenied) {
            return $renderDenied($request);
        });

        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) use ($renderDenied) {
            return $renderDenied($request);
        });

        $handleTokenExpired = function (Request $request) {
            if ($request->is('logout')) {
                Auth::logout();
                if ($request->hasSession()) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }

                return redirect()->route('login');
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Session expired. Please refresh and try again.'], 419);
            }

            return back()
                ->withInput($request->except('password', 'password_confirmation', '_token'))
                ->with('error', 'Session expired. Please try again.');
        };

        $exceptions->render(function (TokenMismatchException $e, Request $request) use ($handleTokenExpired) {
            return $handleTokenExpired($request);
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) use ($handleTokenExpired) {
            if ($e->getStatusCode() === 419) {
                return $handleTokenExpired($request);
            }

            return null;
        });
    })->create();
