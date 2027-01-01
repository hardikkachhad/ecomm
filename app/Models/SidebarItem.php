<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SidebarItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'route_name',
        'url',
        'permission_name',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function resolvedUrl(): string
    {
        if ($this->route_name && Route::has($this->route_name)) {
            return route($this->route_name);
        }

        if ($this->url && $this->url !== '#') {
            if (Str::startsWith($this->url, ['http://', 'https://'])) {
                return $this->url;
            }

            return url($this->url);
        }

        return url('/admin/menu/' . (Str::slug($this->title) ?: 'not-found'));
    }

    public function isCurrentlyActive(): bool
    {
        if ($this->route_name) {
            $prefix = Str::beforeLast($this->route_name, '.');
            if ($prefix && Str::endsWith($this->route_name, '.index')) {
                return request()->routeIs($prefix . '.*');
            }

            return request()->routeIs($this->route_name);
        }

        if ($this->url && $this->url !== '#') {
            $path = ltrim((string) parse_url($this->url, PHP_URL_PATH), '/');

            return $path !== '' && request()->is($path . '*');
        }

        return false;
    }

    /**
     * Default sidebar entries (excluding Email Inbox).
     */
    public static function defaultDefinitions(): array
    {
        return [
            [
                'title' => 'Dashboard',
                'route_name' => 'admin.dashboard',
                'url' => '/admin/dashboard',
                'permission_name' => 'view dashboard',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Categories',
                'route_name' => 'admin.categories.index',
                'url' => '/admin/categories',
                'permission_name' => 'manage categories',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Products',
                'route_name' => 'admin.products.index',
                'url' => '/admin/products',
                'permission_name' => 'manage products',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Purchased Orders',
                'route_name' => 'admin.orders.index',
                'url' => '/admin/orders',
                'permission_name' => 'manage orders',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Roles & Permissions',
                'route_name' => 'admin.roles.index',
                'url' => '/admin/roles',
                'permission_name' => 'manage roles',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Users & Permissions',
                'route_name' => 'admin.users.index',
                'url' => '/admin/users',
                'permission_name' => 'manage users',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'title' => 'Sidebar Menu',
                'route_name' => 'admin.sidebar-items.index',
                'url' => '/admin/sidebar-items',
                'permission_name' => 'manage sidebar',
                'sort_order' => 7,
                'is_active' => false,
            ],
        ];
    }

    public static function ensureDefaultsExist(): void
    {
        if (! Schema::hasTable('sidebar_items')) {
            Schema::create('sidebar_items', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('route_name')->nullable();
                $table->string('url')->nullable();
                $table->string('permission_name')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (static::count() > 0) {
            return;
        }

        foreach (static::defaultDefinitions() as $item) {
            static::create($item);
        }
    }
}
