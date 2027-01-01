@extends('layouts.admin')

@section('title', 'Sidebar Menu - Admin | GAP Publications House')
@section('header', 'Dynamic Sidebar Menu')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-3">
        <h2 class="text-lg font-extrabold text-slate-900">Sidebar Menu Items</h2>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/70">{{ $items->total() }} Items</span>
    </div>
    <button type="button" id="open-add-sidebar"
            class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-orange-500 hover:from-blue-700 hover:to-orange-600 text-white text-sm font-bold shadow-sm transition">
        + Add Sidebar Menu
    </button>
</div>

@include('admin.partials.table-toolbar', [
    'action' => route('admin.sidebar-items.index'),
    'searchPlaceholder' => 'Search sidebar items by title, route, URL, or permission...',
    'sortOptions' => [
        'sort_order' => 'Sort Order',
        'title' => 'Menu Title',
        'id' => 'ID',
        'created_at' => 'Created Date',
    ],
    'defaultSort' => 'sort_order',
    'defaultDir' => 'asc',
    'defaultPerPage' => 10,
])

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs whitespace-nowrap">
                <tr>
                    <th class="px-3 py-3 w-10">Drag</th>
                    <th class="px-3 py-3">Order</th>
                    <th class="px-3.5 py-3">Menu Title</th>
                    <th class="px-3.5 py-3">Route / URL</th>
                    <th class="px-3.5 py-3">Permission</th>
                    <th class="px-3.5 py-3">Status</th>
                    <th class="px-3.5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="sidebar-tbody" class="divide-y divide-slate-100">
                @forelse($items as $item)
                    <tr id="sidebar-row-{{ $item->id }}" draggable="true" data-id="{{ $item->id }}"
                        class="sidebar-draggable-row hover:bg-slate-50 transition cursor-grab active:cursor-grabbing align-middle">
                        <td class="px-3 py-3 text-slate-400 select-none whitespace-nowrap" title="Drag to reorder">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M7 4a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 13a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3z"/>
                            </svg>
                        </td>
                        <td class="sidebar-order-cell px-3 py-3 font-bold text-slate-500 whitespace-nowrap">{{ $item->sort_order }}</td>
                        <td class="px-3.5 py-3 font-bold text-slate-900 whitespace-nowrap">{{ $item->title }}</td>
                        <td class="px-3.5 py-3 text-xs text-slate-500">
                            @if($item->route_name)
                                <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold break-words">{{ $item->route_name }}</span>
                            @elseif($item->url && $item->url !== '#')
                                <span class="break-words">{{ $item->url }}</span>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded-full bg-orange-50 text-orange-700 border border-orange-200 font-semibold whitespace-nowrap">No URL (404)</span>
                            @endif
                        </td>
                        <td class="px-3.5 py-3 whitespace-nowrap">
                            @if($item->permission_name)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">
                                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0"></span>
                                    {{ ucwords($item->permission_name) }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400 shrink-0"></span>
                                    All Panel Users
                                </span>
                            @endif
                        </td>
                        <td class="px-3.5 py-3 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $item->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-3.5 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-2">
                                <button type="button"
                                        class="edit-sidebar-btn px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs"
                                        data-id="{{ $item->id }}"
                                        data-title="{{ $item->title }}"
                                        data-route-name="{{ $item->route_name ?? '' }}"
                                        data-url="{{ $item->url ?? '' }}"
                                        data-permission-name="{{ $item->permission_name ?? '' }}"
                                        data-sort-order="{{ $item->sort_order }}"
                                        data-is-active="{{ $item->is_active ? '1' : '0' }}"
                                        data-update-url="{{ route('admin.sidebar-items.update', $item) }}">
                                    Edit
                                </button>
                                <button type="button"
                                        class="delete-sidebar-btn px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs"
                                        data-id="{{ $item->id }}"
                                        data-delete-url="{{ route('admin.sidebar-items.destroy', $item) }}">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr id="sidebar-empty-row">
                        <td colspan="7" class="px-3.5 py-8 text-center text-slate-500">No sidebar items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    @include('partials.pagination', ['paginator' => $items])
</div>

<div id="sidebar-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-3 sm:p-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-r from-blue-600 to-orange-500 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold text-lg">S</div>
                <div>
                    <h2 id="sidebar-modal-title" class="text-lg font-extrabold">Add Sidebar Menu</h2>
                    <p class="text-xs text-blue-100">Sidebar Navigation Item</p>
                </div>
            </div>
            <button type="button" id="close-sidebar-modal" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xl font-bold transition">&times;</button>
        </div>

        <form id="sidebar-modal-form" class="flex-1 overflow-y-auto p-5 sm:p-6 space-y-4">
            <div id="sidebar-modal-errors" class="hidden rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-800 space-y-1"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="modal-sidebar-title" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Menu Title</label>
                    <input id="modal-sidebar-title" type="text" name="title" required
                           placeholder="e.g. Reports, Storefront, Coupons"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm capitalize focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>

                <div>
                    <label for="modal-sidebar-order" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sort Order</label>
                    <input id="modal-sidebar-order" type="number" min="0" name="sort_order" value="8"
                           placeholder="e.g. 1, 2, 3..."
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="modal-sidebar-route" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Route Name (Optional)</label>
                    <input id="modal-sidebar-route" type="text" name="route_name"
                           placeholder="e.g. admin.dashboard or home"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>

                <div>
                    <label for="modal-sidebar-url" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Custom URL (Optional)</label>
                    <input id="modal-sidebar-url" type="text" name="url"
                           placeholder="e.g. /admin/orders or /"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>

            <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4 space-y-1.5">
                <label for="modal-sidebar-permission" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Required Permission (Optional)</label>
                <div class="relative">
                    <select id="modal-sidebar-permission" name="permission_name"
                            class="w-full appearance-none pl-4 pr-10 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-medium text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        <option value="">All Admin Panel Users (No restriction)</option>
                        @foreach($permissions as $perm)
                            <option value="{{ $perm->name }}">{{ ucwords($perm->name) }}</option>
                        @endforeach
                    </select>
                    <svg class="w-4 h-4 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
                <p class="text-[11px] text-slate-400">Only users with this permission will see this item in the sidebar.</p>
            </div>

            <label class="inline-flex items-center gap-2.5 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer">
                <input id="modal-sidebar-active" type="checkbox" name="is_active" value="1" checked
                       class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span class="text-sm font-semibold text-slate-700">Show item in sidebar</span>
            </label>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" id="cancel-sidebar-modal" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition">
                    Cancel
                </button>
                <button type="submit" id="sidebar-submit-btn" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition">
                    Save Menu Item
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const storeUrl = @json(route('admin.sidebar-items.store'));
        const reorderUrl = @json(route('admin.sidebar-items.reorder'));

        const modal = document.getElementById('sidebar-modal');
        const form = document.getElementById('sidebar-modal-form');
        const titleEl = document.getElementById('sidebar-modal-title');
        const submitBtn = document.getElementById('sidebar-submit-btn');
        const errorsEl = document.getElementById('sidebar-modal-errors');
        const tbody = document.getElementById('sidebar-tbody');

        const titleInput = document.getElementById('modal-sidebar-title');
        const orderInput = document.getElementById('modal-sidebar-order');
        const routeInput = document.getElementById('modal-sidebar-route');
        const urlInput = document.getElementById('modal-sidebar-url');
        const permSelect = document.getElementById('modal-sidebar-permission');
        const activeInput = document.getElementById('modal-sidebar-active');

        let mode = 'create';
        let activeUrl = storeUrl;

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function ucwords(str) {
            return String(str ?? '').replace(/\b\w/g, c => c.toUpperCase());
        }

        function openModal(isEdit, data = {}) {
            mode = isEdit ? 'edit' : 'create';
            activeUrl = isEdit ? data.updateUrl : storeUrl;
            titleEl.textContent = isEdit ? 'Edit Sidebar Menu' : 'Add Sidebar Menu';
            submitBtn.textContent = isEdit ? 'Update Menu Item' : 'Save Menu Item';

            titleInput.value = data.title || '';
            orderInput.value = data.sortOrder ?? (tbody.querySelectorAll('tr').length + 1);
            routeInput.value = data.routeName || '';
            urlInput.value = data.url || '';
            permSelect.value = data.permissionName || '';
            activeInput.checked = isEdit ? data.isActive === '1' : true;

            errorsEl.classList.add('hidden');
            errorsEl.innerHTML = '';
            window.openAdminModal(modal, titleInput);
        }

        function closeModal() {
            window.closeAdminModal(modal);
        }

        function renderRow(item) {
            const routeCell = item.route_name
                ? `<span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold break-words">${escapeHtml(item.route_name)}</span>`
                : (item.url && item.url !== '#'
                    ? `<span class="break-words">${escapeHtml(item.url)}</span>`
                    : '<span class="inline-block px-2 py-0.5 rounded-full bg-orange-50 text-orange-700 border border-orange-200 font-semibold whitespace-nowrap">No URL (404)</span>');

            const permCell = item.permission_name
                ? `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0"></span>${escapeHtml(ucwords(item.permission_name))}</span>`
                : '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-slate-400 shrink-0"></span>All Panel Users</span>';

            const statusClass = item.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500';
            const statusLabel = item.is_active ? 'Active' : 'Hidden';

            return `
                <tr id="sidebar-row-${item.id}" draggable="true" data-id="${item.id}"
                    class="sidebar-draggable-row hover:bg-slate-50 transition cursor-grab active:cursor-grabbing align-middle">
                    <td class="px-3 py-3 text-slate-400 select-none whitespace-nowrap" title="Drag to reorder">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M7 4a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 13a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3z"/>
                        </svg>
                    </td>
                    <td class="sidebar-order-cell px-3 py-3 font-bold text-slate-500 whitespace-nowrap">${Number(item.sort_order)}</td>
                    <td class="px-3.5 py-3 font-bold text-slate-900 whitespace-nowrap">${escapeHtml(item.title)}</td>
                    <td class="px-3.5 py-3 text-xs text-slate-500">${routeCell}</td>
                    <td class="px-3.5 py-3 whitespace-nowrap">${permCell}</td>
                    <td class="px-3.5 py-3 whitespace-nowrap">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold ${statusClass}">${statusLabel}</span>
                    </td>
                    <td class="px-3.5 py-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-2">
                            <button type="button"
                                    class="edit-sidebar-btn px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs"
                                    data-id="${item.id}"
                                    data-title="${escapeHtml(item.title)}"
                                    data-route-name="${escapeHtml(item.route_name)}"
                                    data-url="${escapeHtml(item.url)}"
                                    data-permission-name="${escapeHtml(item.permission_name)}"
                                    data-sort-order="${Number(item.sort_order)}"
                                    data-is-active="${item.is_active ? '1' : '0'}"
                                    data-update-url="${escapeHtml(item.update_url)}">
                                Edit
                            </button>
                            <button type="button"
                                    class="delete-sidebar-btn px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs"
                                    data-id="${item.id}"
                                    data-delete-url="${escapeHtml(item.delete_url)}">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }

        document.getElementById('open-add-sidebar').addEventListener('click', () => openModal(false));
        document.getElementById('close-sidebar-modal').addEventListener('click', closeModal);
        document.getElementById('cancel-sidebar-modal').addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        tbody.addEventListener('click', async (e) => {
            const editBtn = e.target.closest('.edit-sidebar-btn');
            if (editBtn) {
                openModal(true, {
                    id: editBtn.dataset.id,
                    title: editBtn.dataset.title,
                    routeName: editBtn.dataset.routeName,
                    url: editBtn.dataset.url,
                    permissionName: editBtn.dataset.permissionName,
                    sortOrder: editBtn.dataset.sortOrder,
                    isActive: editBtn.dataset.isActive,
                    updateUrl: editBtn.dataset.updateUrl,
                });
                return;
            }

            const deleteBtn = e.target.closest('.delete-sidebar-btn');
            if (deleteBtn) {
                const confirmed = await window.confirmAdminDelete(
                    'Delete Sidebar Item?',
                    'This item will be removed from the sidebar menu.'
                );
                if (!confirmed) return;

                const res = await fetch(deleteBtn.dataset.deleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });
                const json = await res.json();
                if (res.ok) {
                    document.getElementById(`sidebar-row-${deleteBtn.dataset.id}`)?.remove();
                    if (json.visible_sidebar) {
                        window.refreshAdminSidebar(json.visible_sidebar);
                    }
                    window.showAdminAlert('delete', json.message || 'Sidebar item deleted.');
                } else {
                    window.showAdminAlert('error', json.message || 'Could not delete sidebar item.');
                }
            }
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            errorsEl.classList.add('hidden');
            errorsEl.innerHTML = '';
            submitBtn.disabled = true;

            const payload = new FormData(form);
            if (!activeInput.checked) {
                payload.set('is_active', '0');
            }
            if (mode === 'edit') {
                payload.append('_method', 'PUT');
            }

            try {
                const res = await fetch(activeUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: payload,
                });

                const data = await res.json();

                if (!res.ok) {
                    const msgs = data.errors
                        ? Object.values(data.errors).flat()
                        : [data.message || 'Validation failed.'];
                    errorsEl.innerHTML = msgs.map(m => `<p>${escapeHtml(m)}</p>`).join('');
                    errorsEl.classList.remove('hidden');
                    return;
                }

                document.getElementById('sidebar-empty-row')?.remove();
                const rowHtml = renderRow(data.item);

                if (mode === 'edit') {
                    const existing = document.getElementById(`sidebar-row-${data.item.id}`);
                    if (existing) existing.outerHTML = rowHtml;
                } else {
                    tbody.insertAdjacentHTML('beforeend', rowHtml);
                }

                if (data.visible_sidebar) {
                    window.refreshAdminSidebar(data.visible_sidebar);
                }

                closeModal();
                window.showAdminAlert(mode === 'edit' ? 'update' : 'add', data.message);
            } catch (err) {
                errorsEl.innerHTML = '<p>Request failed. Please try again.</p>';
                errorsEl.classList.remove('hidden');
            } finally {
                submitBtn.disabled = false;
            }
        });

        // Drag and Drop Row Reordering (auto-updates sort_order & live sidebar)
        let draggedRow = null;
        let initialOrderSnapshot = '';

        function getOrderedIds() {
            return Array.from(tbody.querySelectorAll('tr.sidebar-draggable-row'))
                .map(row => Number(row.dataset.id))
                .filter(Boolean);
        }

        tbody.addEventListener('dragstart', (e) => {
            if (e.target.closest('button')) {
                e.preventDefault();
                return;
            }
            const row = e.target.closest('tr.sidebar-draggable-row');
            if (!row) return;

            draggedRow = row;
            initialOrderSnapshot = JSON.stringify(getOrderedIds());
            row.classList.add('opacity-50', 'bg-indigo-50');
            if (e.dataTransfer) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', row.dataset.id || '');
            }
        });

        tbody.addEventListener('dragover', (e) => {
            e.preventDefault();
            if (!draggedRow) return;

            const targetRow = e.target.closest('tr.sidebar-draggable-row');
            if (!targetRow || targetRow === draggedRow) return;

            const rect = targetRow.getBoundingClientRect();
            const isAfter = (e.clientY - rect.top) > (rect.height / 2);
            if (isAfter) {
                targetRow.after(draggedRow);
            } else {
                targetRow.before(draggedRow);
            }
        });

        tbody.addEventListener('dragend', async () => {
            if (!draggedRow) return;
            draggedRow.classList.remove('opacity-50', 'bg-indigo-50');
            draggedRow = null;

            const orderedIds = getOrderedIds();
            if (JSON.stringify(orderedIds) === initialOrderSnapshot || orderedIds.length === 0) {
                return;
            }

            // Update sort_order badges and edit button dataset immediately
            Array.from(tbody.querySelectorAll('tr.sidebar-draggable-row')).forEach((row, index) => {
                const newOrder = index + 1;
                const orderCell = row.querySelector('.sidebar-order-cell');
                if (orderCell) orderCell.textContent = String(newOrder);
                const editBtn = row.querySelector('.edit-sidebar-btn');
                if (editBtn) editBtn.dataset.sortOrder = String(newOrder);
            });

            try {
                const res = await fetch(reorderUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ ordered_ids: orderedIds }),
                });

                const data = await res.json();
                if (res.ok) {
                    if (data.visible_sidebar) {
                        window.refreshAdminSidebar(data.visible_sidebar);
                    }
                    window.showAdminAlert('update', data.message || 'Sidebar sort order updated.');
                } else {
                    window.showAdminAlert('error', data.message || 'Could not save order.');
                }
            } catch (err) {
                window.showAdminAlert('error', 'Network error while updating sidebar order.');
            }
        });
    })();
</script>
@endpush
