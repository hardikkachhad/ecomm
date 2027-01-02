<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\SidebarItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    
    public function register(): void
    {
        
    }

    
    public function boot(): void
    {
        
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
                ->where(function ($q) {
                    $q->whereNull('route_name')
                        ->orWhere('route_name', '!=', 'admin.sidebar-items.index');
                })
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $visible = $items->filter(function (SidebarItem $item) use ($user) {
                return ! $item->permission_name || $user->can($item->permission_name);
            })->values();

            $view->with('adminSidebarItems', $visible);
        });

        View::composer('layouts.app', function ($view): void {
            $viewData = $view->getData();
            $headerCategories = $viewData['categories'] ?? Category::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'slug']);

            $view->with('headerCategories', $headerCategories);
        });
    }
}
