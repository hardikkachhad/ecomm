<?php

namespace App\Support;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionCatalog
{
    public const ALL = [
        'view dashboard',
        'manage categories',
        'manage products',
        'manage orders',
        'manage sidebar',
        'manage roles',
        'manage users',
    ];

    /**
     * Default 5 permissions pre-selected when creating a new role or staff user.
     */
    public const DEFAULT_SELECTED = [
        'view dashboard',
        'manage categories',
        'manage products',
        'manage orders',
        'manage sidebar',
    ];

    /**
     * Ensure all default permissions exist in the database.
     */
    public static function ensureExists(): void
    {
        $existingCount = Permission::whereIn('name', self::ALL)->count();
        if ($existingCount === count(self::ALL)) {
            return;
        }

        foreach (self::ALL as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * Keep permissions strictly user-wise for all non-admin roles.
     */
    public static function ensureUserWisePermissions(): void
    {
        $rolesWithPerms = Role::with(['permissions', 'users'])
            ->whereNotIn('name', ['admin', 'user'])
            ->get()
            ->filter(fn (Role $role) => $role->permissions->isNotEmpty());

        if ($rolesWithPerms->isEmpty()) {
            return;
        }

        foreach ($rolesWithPerms as $role) {
            $permNames = $role->permissions->pluck('name')->all();
            foreach ($role->users as $user) {
                $user->givePermissionTo($permNames);
            }
            $role->syncPermissions([]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
