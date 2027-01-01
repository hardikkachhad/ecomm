<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SidebarItem;
use App\Support\PermissionCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

class SidebarItemController extends Controller
{
    public function index(Request $request): View
    {
        PermissionCatalog::ensureExists();
        SidebarItem::ensureDefaultsExist();

        $search = trim((string) $request->query('search', ''));
        $allowedSorts = ['sort_order', 'title', 'id', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'sort_order';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';
        $perPage = in_array((int) $request->query('per_page'), [5, 10, 25, 50], true) ? (int) $request->query('per_page') : 10;

        $items = SidebarItem::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('route_name', 'like', "%{$search}%")
                        ->orWhere('url', 'like', "%{$search}%")
                        ->orWhere('permission_name', 'like', "%{$search}%");
                });
            })
            ->orderBy($sort, $dir)
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        $permissions = Permission::orderBy('id')->get();

        return view('admin.sidebar-items.index', compact('items', 'permissions'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $this->validateItem($request);

        $item = SidebarItem::create([
            'title' => Str::title(trim($validated['title'])),
            'route_name' => filled($validated['route_name'] ?? null) ? trim($validated['route_name']) : null,
            'url' => filled($validated['url'] ?? null) ? trim($validated['url']) : null,
            'permission_name' => $validated['permission_name'] ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Sidebar item '{$item->title}' added to menu.",
                'item' => $this->serializeItem($item),
                'visible_sidebar' => $this->visibleSidebarForCurrentUser(),
            ], 201);
        }

        return redirect()->route('admin.sidebar-items.index')
            ->with('success', "Sidebar item '{$item->title}' added.");
    }

    public function update(Request $request, SidebarItem $sidebarItem): JsonResponse|RedirectResponse
    {
        $validated = $this->validateItem($request);

        $sidebarItem->update([
            'title' => Str::title(trim($validated['title'])),
            'route_name' => filled($validated['route_name'] ?? null) ? trim($validated['route_name']) : null,
            'url' => filled($validated['url'] ?? null) ? trim($validated['url']) : null,
            'permission_name' => $validated['permission_name'] ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Sidebar item '{$sidebarItem->title}' updated.",
                'item' => $this->serializeItem($sidebarItem),
                'visible_sidebar' => $this->visibleSidebarForCurrentUser(),
            ]);
        }

        return redirect()->route('admin.sidebar-items.index')
            ->with('success', "Sidebar item '{$sidebarItem->title}' updated.");
    }

    public function destroy(Request $request, SidebarItem $sidebarItem): JsonResponse|RedirectResponse
    {
        $title = $sidebarItem->title;
        $sidebarItem->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Sidebar item '{$title}' deleted.",
                'visible_sidebar' => $this->visibleSidebarForCurrentUser(),
            ]);
        }

        return redirect()->route('admin.sidebar-items.index')
            ->with('success', "Sidebar item '{$title}' deleted.");
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['integer', 'exists:sidebar_items,id'],
        ]);

        DB::transaction(function () use ($validated): void {
            foreach ($validated['ordered_ids'] as $index => $id) {
                SidebarItem::where('id', $id)->update(['sort_order' => $index + 1]);
            }
        });

        return response()->json([
            'message' => 'Sidebar sort order updated successfully.',
            'visible_sidebar' => $this->visibleSidebarForCurrentUser(),
        ]);
    }

    private function validateItem(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'route_name' => [
                'nullable',
                'string',
                'max:150',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (filled($value) && ! Route::has((string) $value)) {
                        $fail("The route '{$value}' does not exist.");
                    }
                },
            ],
            'url' => ['nullable', 'string', 'max:255'],
            'permission_name' => ['nullable', 'string', 'exists:permissions,name'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function serializeItem(SidebarItem $item): array
    {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'route_name' => $item->route_name ?? '',
            'url' => $item->url ?? '',
            'resolved_url' => $item->resolvedUrl(),
            'permission_name' => $item->permission_name ?? '',
            'sort_order' => $item->sort_order,
            'is_active' => (bool) $item->is_active,
            'update_url' => route('admin.sidebar-items.update', $item),
            'delete_url' => route('admin.sidebar-items.destroy', $item),
        ];
    }

    private function visibleSidebarForCurrentUser(): array
    {
        $user = Auth::user();

        return SidebarItem::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('route_name')
                    ->orWhere('route_name', '!=', 'admin.sidebar-items.index');
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->filter(fn (SidebarItem $item) => ! $item->permission_name || $user->can($item->permission_name))
            ->map(fn (SidebarItem $item) => [
                'title' => $item->title,
                'href' => $item->resolvedUrl(),
                'is_active' => $item->route_name === 'admin.sidebar-items.index',
            ])
            ->values()
            ->all();
    }
}
