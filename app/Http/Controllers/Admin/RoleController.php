<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    /**
     * Roles & Permissions section: focused on Permissions CRUD.
     */
    public function index(Request $request): View
    {
        PermissionCatalog::ensureExists();

        $search = trim((string) $request->query('search', ''));
        $allowedSorts = ['id', 'name', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'id';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';
        $perPage = in_array((int) $request->query('per_page'), [5, 10, 25, 50], true) ? (int) $request->query('per_page') : 5;

        $permissions = Permission::withCount('roles')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy($sort, $dir)
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.roles.index', compact('permissions'));
    }

    public function storePermission(Request $request): JsonResponse|RedirectResponse
    {
        $request->merge([
            'name' => strtolower(trim((string) $request->input('name', ''))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:permissions,name'],
        ]);

        $permission = Permission::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Permission '{$permission->name}' created successfully.",
                'permission' => $this->serializePermission($permission),
            ], 201);
        }

        return redirect()->route('admin.roles.index')
            ->with('success', "Permission '{$permission->name}' created successfully.");
    }

    public function updatePermission(Request $request, Permission $permission): JsonResponse|RedirectResponse
    {
        $isCore = in_array($permission->name, PermissionCatalog::ALL, true);

        $request->merge([
            'name' => strtolower(trim((string) $request->input('name', ''))),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('permissions', 'name')->ignore($permission->id),
            ],
        ]);

        if ($isCore && $validated['name'] !== $permission->name) {
            $msg = "Core permission '{$permission->name}' cannot be renamed.";
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $permission->update(['name' => $validated['name']]);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Permission '{$permission->name}' updated successfully.",
                'permission' => $this->serializePermission($permission),
            ]);
        }

        return redirect()->route('admin.roles.index')
            ->with('success', "Permission '{$permission->name}' updated successfully.");
    }

    public function destroyPermission(Request $request, Permission $permission): JsonResponse|RedirectResponse
    {
        if (in_array($permission->name, PermissionCatalog::ALL, true)) {
            $msg = "Core permission '{$permission->name}' cannot be deleted.";
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $permName = $permission->name;
        $permission->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Permission '{$permName}' deleted successfully.",
            ]);
        }

        return redirect()->route('admin.roles.index')
            ->with('success', "Permission '{$permName}' deleted successfully.");
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $request->merge([
            'name' => strtolower(trim((string) $request->input('name', ''))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:roles,name'],
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Role '{$role->name}' created! It is now available in Assign Role.",
                'role' => $this->serializeRole($role),
            ], 201);
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Role '{$role->name}' created successfully.");
    }

    public function update(Request $request, Role $role): JsonResponse|RedirectResponse
    {
        $isCoreRole = in_array($role->name, ['admin', 'user'], true);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')->ignore($role->id),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $newName = $isCoreRole ? $role->name : strtolower(trim($validated['name']));
        $role->update(['name' => $newName]);

        if ($role->name === 'admin') {
            $role->syncPermissions(Permission::pluck('name')->all());
        } else {
            $role->syncPermissions($validated['permissions'] ?? []);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Role '{$role->name}' updated successfully.",
                'role' => $this->serializeRole($role),
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Role '{$role->name}' updated successfully.");
    }

    public function destroy(Request $request, Role $role): JsonResponse|RedirectResponse
    {
        if (in_array($role->name, ['admin', 'user'], true)) {
            $msg = "Core role '{$role->name}' cannot be deleted.";

            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $roleName = $role->name;
        $role->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Role '{$roleName}' deleted successfully.",
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Role '{$roleName}' deleted successfully.");
    }

    private function serializePermission(Permission $permission): array
    {
        $permission->loadCount('roles');
        $isCore = in_array($permission->name, PermissionCatalog::ALL, true);

        return [
            'id' => $permission->id,
            'name' => $permission->name,
            'display_name' => ucwords($permission->name),
            'is_core' => $isCore,
            'roles_count' => $permission->roles_count,
            'update_url' => route('admin.permissions.update', $permission),
            'delete_url' => route('admin.permissions.destroy', $permission),
        ];
    }

    private function serializeRole(Role $role): array
    {
        $role->load('permissions')->loadCount('users');

        return [
            'id' => $role->id,
            'name' => $role->name,
            'is_core' => in_array($role->name, ['admin', 'user'], true),
            'users_count' => $role->users_count,
            'permissions' => $role->permissions->pluck('name')->values()->all(),
            'update_url' => route('admin.roles.update', $role),
            'delete_url' => route('admin.roles.destroy', $role),
        ];
    }
}
