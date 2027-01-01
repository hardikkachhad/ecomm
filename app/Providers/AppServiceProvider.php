<?php

namespace App\Providers;

use App\Models\SidebarItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Super-admin role automatically passes all permission gates
        Gate::before(function ($user, $ability) {
            return method_exists($user, 'hasRole') && $user->hasRole('admin') ? true : null;
        });

        View::composer('layouts.admin', function ($view): void {
            $user = Auth::user();
            if (! $user) {
                $view->with('adminSidebarItems', collect());

                return;
            }

            SidebarItem::ensureDefaultsExist();
            $items = SidebarItem::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $visible = $items->filter(function (SidebarItem $item) use ($user) {
                return ! $item->permission_name || $user->can($item->permission_name);
            })->values();

            $view->with('adminSidebarItems', $visible);
        });
    }
}
