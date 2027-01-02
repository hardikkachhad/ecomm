@extends('layouts.admin')

@section('title', 'Permissions - Admin | GAP Publications House')
@section('header', 'Permissions Management')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-3">
        <h2 class="text-lg font-extrabold text-slate-900">Permissions List</h2>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/70">{{ $permissions->total() }} Permissions</span>
    </div>
    <button type="button" id="open-add-permission"
            class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-orange-500 hover:from-blue-700 hover:to-orange-600 text-white text-sm font-bold shadow-sm transition">
        + Add Permission
    </button>
</div>

@include('admin.partials.table-toolbar', [
    'action' => route('admin.roles.index'),
    'searchPlaceholder' => 'Search permissions by name...',
    'sortOptions' => [
        'id' => 'Permission ID',
        'name' => 'Permission Name',
        'created_at' => 'Created Date',
    ],
    'defaultSort' => 'id',
    'defaultDir' => 'asc',
])

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs whitespace-nowrap">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Permission Title</th>
                    <th class="px-4 py-3">Permission Key</th>
                    <th class="px-4 py-3">Assigned Roles</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="permissions-tbody" class="divide-y divide-slate-100">
                @forelse($permissions as $perm)
                    @php
                        $isCore = in_array($perm->name, \App\Support\PermissionCatalog::ALL, true);
                    @endphp
                    <tr id="permission-row-{{ $perm->id }}" class="hover:bg-slate-50 align-middle">
                        <td class="px-4 py-3.5 text-slate-500 font-semibold whitespace-nowrap">#{{ $perm->id }}</td>
                        <td class="px-4 py-3.5 font-bold text-slate-900">
                            {{ ucwords($perm->name) }}
                            @if($isCore)
                                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">Core</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0"></span>
                                {{ $perm->name }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700">
                                {{ $perm->roles_count }} Roles
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            @if(! $isCore)
                                <div class="inline-flex items-center justify-end gap-2">
                                    <button type="button"
                                            class="edit-permission-btn px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs"
                                            data-id="{{ $perm->id }}"
                                            data-name="{{ $perm->name }}"
                                            data-update-url="{{ route('admin.permissions.update', $perm) }}">
                                        Edit
                                    </button>
                                    <button type="button"
                                            class="delete-permission-btn px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs"
                                            data-id="{{ $perm->id }}"
                                            data-delete-url="{{ route('admin.permissions.destroy', $perm) }}">
                                        Delete
                                    </button>
                                </div>
                            @else
                                <span class="text-xs text-slate-400 font-medium">System Protected</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr id="permissions-empty-row">
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">No permissions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    @include('partials.pagination', ['paginator' => $permissions])
</div>

<div id="permission-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-r from-blue-600 to-orange-500 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center font-bold text-lg shadow-inner">P</div>
                <div>
                    <h2 id="permission-modal-title" class="text-lg font-extrabold">Add New Permission</h2>
                    <p class="text-xs text-blue-100">Create Access Permission</p>
                </div>
            </div>
            <button type="button" id="close-permission-modal" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xl font-bold transition">&times;</button>
        </div>

        <form id="permission-modal-form" class="flex-1 flex flex-col min-h-0">
            <div class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4">
                <div id="permission-modal-errors" class="hidden rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-800 space-y-1"></div>

                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4 space-y-1.5">
                    <label for="modal-permission-name" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Permission Name</label>
                    <input id="modal-permission-name" type="text" name="name" required
                           placeholder="e.g. manage coupons, view reports"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-medium focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    <p class="text-[11px] text-slate-400">Saved in lowercase key format (e.g. manage reports).</p>
                </div>
            </div>

            <div class="px-4 sm:px-6 py-3.5 sm:py-4 bg-slate-50 border-t border-slate-200 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 sm:gap-3 shrink-0">
                <button type="button" id="cancel-permission-modal" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 font-semibold text-sm hover:bg-slate-100 transition">
                    Cancel
                </button>
                <button type="submit" id="permission-submit-btn" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition">
                    Save Permission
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
        const storeUrl = @json(route('admin.permissions.store'));

        const modal = document.getElementById('permission-modal');
        const form = document.getElementById('permission-modal-form');
        const titleEl = document.getElementById('permission-modal-title');
        const submitBtn = document.getElementById('permission-submit-btn');
        const errorsEl = document.getElementById('permission-modal-errors');
        const nameInput = document.getElementById('modal-permission-name');
        const tbody = document.getElementById('permissions-tbody');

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

        function openModal(isEdit, data = {}) {
            mode = isEdit ? 'edit' : 'create';
            activeUrl = isEdit ? data.updateUrl : storeUrl;
            titleEl.textContent = isEdit ? 'Edit Permission' : 'Add New Permission';
            submitBtn.textContent = isEdit ? 'Update Permission' : 'Save Permission';
            nameInput.value = data.name || '';
            errorsEl.classList.add('hidden');
            errorsEl.innerHTML = '';
            window.openAdminModal(modal, nameInput);
        }

        function closeModal() {
            window.closeAdminModal(modal);
        }

        function renderRow(p) {
            const actionsHtml = !p.is_core
                ? `
                    <button type="button"
                            class="edit-permission-btn px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs"
                            data-id="${p.id}"
                            data-name="${escapeHtml(p.name)}"
                            data-update-url="${escapeHtml(p.update_url)}">
                        Edit
                    </button>
                    <button type="button"
                            class="delete-permission-btn px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs"
                            data-id="${p.id}"
                            data-delete-url="${escapeHtml(p.delete_url)}">
                        Delete
                    </button>
                `
                : '<span class="text-xs text-slate-400 font-medium">System Protected</span>';

            return `
                <tr id="permission-row-${p.id}" class="hover:bg-slate-50 align-middle">
                    <td class="px-4 py-3.5 text-slate-500 font-semibold whitespace-nowrap">#${p.id}</td>
                    <td class="px-4 py-3.5 font-bold text-slate-900">${escapeHtml(p.display_name)}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0"></span>
                            ${escapeHtml(p.name)}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700">
                            ${Number(p.roles_count ?? 0)} Roles
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-right whitespace-nowrap"><div class="inline-flex items-center justify-end gap-2">${actionsHtml}</div></td>
                </tr>
            `;
        }

        document.getElementById('open-add-permission').addEventListener('click', () => openModal(false));
        document.getElementById('close-permission-modal').addEventListener('click', closeModal);
        document.getElementById('cancel-permission-modal').addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        tbody.addEventListener('click', async (e) => {
            const editBtn = e.target.closest('.edit-permission-btn');
            if (editBtn) {
                openModal(true, {
                    id: editBtn.dataset.id,
                    name: editBtn.dataset.name,
                    updateUrl: editBtn.dataset.updateUrl,
                });
                return;
            }

            const deleteBtn = e.target.closest('.delete-permission-btn');
            if (deleteBtn) {
                const confirmed = await window.confirmAdminDelete(
                    'Delete Permission?',
                    'This permission will be removed from all roles and users.'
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
                    document.getElementById(`permission-row-${deleteBtn.dataset.id}`)?.remove();
                    window.showAdminAlert('delete', json.message || 'Permission deleted.');
                } else {
                    window.showAdminAlert('error', json.message || 'Could not delete permission.');
                }
            }
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            errorsEl.classList.add('hidden');
            errorsEl.innerHTML = '';
            submitBtn.disabled = true;

            const payload = new FormData(form);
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

                document.getElementById('permissions-empty-row')?.remove();
                const rowHtml = renderRow(data.permission);

                if (mode === 'edit') {
                    const existing = document.getElementById(`permission-row-${data.permission.id}`);
                    if (existing) existing.outerHTML = rowHtml;
                } else {
                    tbody.insertAdjacentHTML('beforeend', rowHtml);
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
    })();
</script>
@endpush
