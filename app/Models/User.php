<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function canAccessAdminPanel(): bool
    {
        return $this->hasRole('admin') || $this->getAllPermissions()->isNotEmpty();
    }

    public function firstAdminRoute(): string
    {
        $map = [
            'view dashboard' => 'admin.dashboard',
            'manage categories' => 'admin.categories.index',
            'manage products' => 'admin.products.index',
            'manage orders' => 'admin.orders.index',
            'manage sidebar' => 'admin.sidebar-items.index',
            'manage roles' => 'admin.roles.index',
            'manage users' => 'admin.users.index',
        ];

        if ($this->hasRole('admin')) {
            return 'admin.dashboard';
        }

        foreach ($map as $permission => $routeName) {
            if ($this->can($permission)) {
                return $routeName;
            }
        }

        return 'home';
    }
}
