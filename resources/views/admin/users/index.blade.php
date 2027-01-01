@extends('layouts.admin')

@section('title', 'Users & Permissions')
@section('header', 'Users & Permissions')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-3">
        <h2 class="text-lg font-extrabold text-slate-900">Users List</h2>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">{{ $users->total() }} Users</span>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
        <button type="button" id="open-add-role"
                class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold shadow-sm transition">
            + Add Role
        </button>
        <button type="button" id="open-add-user"
                class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm transition">
            + Add User
        </button>
    </div>
</div>

@include('admin.partials.table-toolbar', [
    'action' => route('admin.users.index'),
    'searchPlaceholder' => 'Search users by name, email, or role...',
    'sortOptions' => [
        'id' => 'Latest ID',
        'name' => 'Name',
        'email' => 'Email',
        'created_at' => 'Created Date',
    ],
    'defaultSort' => 'id',
    'defaultDir' => 'desc',
])

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">User</th>
                    <th class="px-6 py-3">Roles</th>
                    <th class="px-6 py-3">Granted Permissions</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="users-tbody" class="divide-y divide-slate-100">
                @forelse($users as $user)
                    @php
                        $effectivePerms = $user->getAllPermissions()->pluck('name')->values();
                        $isSelf = $user->id === auth()->id();
                    @endphp
                    <tr id="user-row-{{ $user->id }}" class="hover:bg-slate-50 align-top">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <p class="font-bold text-slate-900">
                                {{ $user->name }}
                                @if($isSelf)
                                    <span class="ml-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-700">You</span>
                                @endif
                            </p>
                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1.5">
                                @forelse($user->roles as $role)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                        {{ ucfirst($role->name) }}
                                    </span>
                                @empty
                                    <span class="text-xs text-slate-400">No role</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1.5">
                                @if($user->hasRole('admin'))
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        All Permissions (Super Admin)
                                    </span>
                                @elseif($effectivePerms->isNotEmpty())
                                    @foreach($effectivePerms as $permName)
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            {{ ucwords($permName) }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-xs text-slate-400">Frontend Customer Only</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                            <button type="button"
                                    class="edit-user-btn px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs"
                                    data-id="{{ $user->id }}"
                                    data-name="{{ $user->name }}"
                                    data-email="{{ $user->email }}"
                                    data-roles='@json($user->roles->pluck("name")->values())'
                                    data-permissions='@json($user->permissions->pluck("name")->values())'
                                    data-update-url="{{ route('admin.users.update', $user) }}">
                                Edit Permissions
                            </button>
                            @if(! $isSelf)
                                <button type="button"
                                        class="delete-user-btn px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs"
                                        data-id="{{ $user->id }}"
                                        data-delete-url="{{ route('admin.users.destroy', $user) }}">
                                    Delete
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr id="users-empty-row">
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    @include('partials.pagination', ['paginator' => $users])
</div>

<!-- Add Role Popup Modal (Inside Users Section) -->
<div id="role-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-r from-amber-500 to-orange-500 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center font-bold text-lg shadow-inner">R</div>
                <div>
                    <h2 class="text-lg font-extrabold">Add New Role</h2>
                    <p class="text-xs text-amber-100">Create a role to assign to users</p>
                </div>
            </div>
            <button type="button" id="close-role-modal" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xl font-bold transition">&times;</button>
        </div>

        <form id="role-modal-form" class="flex-1 flex flex-col min-h-0">
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <div id="role-modal-errors" class="hidden rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-800 space-y-1"></div>

                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4">
                    <label for="modal-role-name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Role Name</label>
                    <input id="modal-role-name" type="text" name="name" required
                           placeholder="e.g. manager, inventory, support"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-medium focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-3 shrink-0">
                <button type="button" id="cancel-role-modal" class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 font-semibold text-sm hover:bg-slate-100 transition">
                    Cancel
                </button>
                <button type="submit" id="role-submit-btn" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm shadow-sm transition">
                    Save Role
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Add User (Account Details Only) / Edit Permissions Popup Modal -->
<div id="user-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center font-bold text-lg shadow-inner">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h2 id="user-modal-title" class="text-lg font-extrabold">Add New User</h2>
                    <p id="user-modal-subtitle" class="text-xs text-indigo-100">Account Details</p>
                </div>
            </div>
            <button type="button" id="close-user-modal" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xl font-bold transition">&times;</button>
        </div>

        <form id="user-modal-form" class="flex-1 flex flex-col min-h-0">
            <div class="flex-1 overflow-y-auto p-6 space-y-5">
                <div id="user-modal-errors" class="hidden rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-800 space-y-1"></div>

                <!-- Account Details Section (Always Visible on Add & Edit) -->
                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4 space-y-4">
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-600">Account Details</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="modal-user-name" class="block text-xs font-semibold text-slate-600 mb-1">Full Name</label>
                            <input id="modal-user-name" type="text" name="name" required
                                   placeholder="Enter user full name"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                        </div>

                        <div>
                            <label for="modal-user-email" class="block text-xs font-semibold text-slate-600 mb-1">Email Address</label>
                            <input id="modal-user-email" type="email" name="email" required
                                   placeholder="e.g. staff@gmail.com"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="modal-user-password" id="modal-user-password-label" class="block text-xs font-semibold text-slate-600 mb-1">Password</label>
                        <input id="modal-user-password" type="password" name="password"
                               placeholder="Enter password (min 6 characters)"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    </div>

                    <div class="space-y-2 pt-1">
                        <label class="block text-xs font-semibold text-slate-600">Assign Role</label>
                        <div id="user-roles-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($roles as $role)
                                <label class="user-role-card flex items-start gap-3 p-3 rounded-xl bg-white border border-slate-200 hover:border-indigo-300 cursor-pointer transition shadow-sm">
                                    <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                           data-role-perms='@json($role->permissions->pluck("name")->values())'
                                           class="user-role-checkbox mt-0.5 w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    <div class="min-w-0">
                                        <span class="block text-sm font-bold text-slate-800">{{ ucfirst($role->name) }}</span>
                                        <span class="block text-[11px] text-slate-500 line-clamp-2">
                                            {{ $role->name === 'admin' ? 'All Permissions' : 'User-wise permissions' }}
                                        </span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Permissions Definition Section (Shown in Add User & Edit Permissions) -->
                <div id="user-permissions-section" class="space-y-4">
                    <!-- Live Role Permissions Preview -->
                    <div id="user-role-perms-box" class="hidden rounded-2xl bg-indigo-50/70 border border-indigo-200 p-3.5 space-y-1.5">
                        <span class="block text-xs font-bold uppercase tracking-wider text-indigo-700">Active Role Permissions</span>
                        <div id="user-role-perms-preview" class="flex flex-wrap gap-1.5"></div>
                    </div>

                    <!-- Direct Permissions with Select All -->
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="text-xs font-bold uppercase tracking-wider text-slate-600">Define User Permissions</label>
                                <p class="text-xs text-slate-400">Select permissions granted to this user</p>
                            </div>
                            <label class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-700 cursor-pointer hover:bg-emerald-100 transition">
                                <input type="checkbox" id="user-select-all" class="rounded border-emerald-300 text-emerald-600 focus:ring-emerald-500">
                                <span>Select All</span>
                                <span id="user-selected-count" class="text-[11px] font-semibold text-emerald-600">(0/{{ $permissions->count() }})</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                            @foreach($permissions as $perm)
                                <label class="user-perm-card flex items-center justify-between gap-2 p-3 rounded-xl bg-white border border-slate-200 hover:border-emerald-300 cursor-pointer transition shadow-sm"
                                       data-perm-name="{{ $perm->name }}">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                                               class="user-perm-checkbox w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                        <div class="min-w-0">
                                            <span class="block text-sm font-bold text-slate-800">{{ ucwords($perm->name) }}</span>
                                            <span class="block text-[11px] text-slate-400 font-mono">{{ $perm->name }}</span>
                                        </div>
                                    </div>
                                    <span class="via-role-badge hidden shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-700">
                                        Via Role
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-3 shrink-0">
                <button type="button" id="cancel-user-modal" class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 font-semibold text-sm hover:bg-slate-100 transition">
                    Cancel
                </button>
                <button type="submit" id="user-submit-btn" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-sm transition">
                    Save User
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
        const storeUserUrl = @json(route('admin.users.store'));
        const storeRoleUrl = @json(route('admin.roles.store'));
        const allPermissionNames = @json($permissions->pluck('name')->values());
        const defaultSelectedPermissions = @json($defaultSelectedPermissions);

        // Role Popup Elements
        const roleModal = document.getElementById('role-modal');
        const roleForm = document.getElementById('role-modal-form');
        const roleErrorsEl = document.getElementById('role-modal-errors');
        const roleNameInput = document.getElementById('modal-role-name');
        const roleSubmitBtn = document.getElementById('role-submit-btn');

        // User Popup Elements
        const userModal = document.getElementById('user-modal');
        const userForm = document.getElementById('user-modal-form');
        const userTitleEl = document.getElementById('user-modal-title');
        const userSubtitleEl = document.getElementById('user-modal-subtitle');
        const userSubmitBtn = document.getElementById('user-submit-btn');
        const userErrorsEl = document.getElementById('user-modal-errors');
        const nameInput = document.getElementById('modal-user-name');
        const emailInput = document.getElementById('modal-user-email');
        const passInput = document.getElementById('modal-user-password');
        const passLabel = document.getElementById('modal-user-password-label');
        const userRolesGrid = document.getElementById('user-roles-grid');
        const userPermissionsSection = document.getElementById('user-permissions-section');
        const permCheckboxes = Array.from(document.querySelectorAll('.user-perm-checkbox'));
        const selectAllCheckbox = document.getElementById('user-select-all');
        const selectedCountEl = document.getElementById('user-selected-count');
        const rolePermsBox = document.getElementById('user-role-perms-box');
        const rolePermsPreview = document.getElementById('user-role-perms-preview');
        const tbody = document.getElementById('users-tbody');

        let userMode = 'create';
        let activeUserUrl = storeUserUrl;

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function ucfirst(str) {
            if (!str) return '';
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        function ucwords(str) {
            return String(str ?? '').replace(/\b\w/g, c => c.toUpperCase());
        }

        function getRoleCheckboxes() {
            return Array.from(document.querySelectorAll('.user-role-checkbox'));
        }

        // Role Modal Logic
        function openRoleModal() {
            roleNameInput.value = '';
            roleErrorsEl.classList.add('hidden');
            roleErrorsEl.innerHTML = '';
            roleModal.classList.remove('hidden');
            roleModal.classList.add('flex');
            roleNameInput.focus();
        }

        function closeRoleModal() {
            roleModal.classList.add('hidden');
            roleModal.classList.remove('flex');
        }

        document.getElementById('open-add-role').addEventListener('click', openRoleModal);
        document.getElementById('close-role-modal').addEventListener('click', closeRoleModal);
        document.getElementById('cancel-role-modal').addEventListener('click', closeRoleModal);
        roleModal.addEventListener('click', (e) => {
            if (e.target === roleModal) closeRoleModal();
        });

        roleForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            roleErrorsEl.classList.add('hidden');
            roleErrorsEl.innerHTML = '';
            roleSubmitBtn.disabled = true;

            try {
                const res = await fetch(storeRoleUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: new FormData(roleForm),
                });

                const data = await res.json();

                if (!res.ok) {
                    const msgs = data.errors
                        ? Object.values(data.errors).flat()
                        : [data.message || 'Validation failed.'];
                    roleErrorsEl.innerHTML = msgs.map(m => `<p>${escapeHtml(m)}</p>`).join('');
                    roleErrorsEl.classList.remove('hidden');
                    return;
                }

                // Append newly created role dynamically into the User Modal Assign Role Grid
                const r = data.role;
                const cardHtml = `
                    <label class="user-role-card flex items-start gap-3 p-3 rounded-xl bg-white border border-slate-200 hover:border-indigo-300 cursor-pointer transition shadow-sm">
                        <input type="checkbox" name="roles[]" value="${escapeHtml(r.name)}"
                               data-role-perms="[]"
                               class="user-role-checkbox mt-0.5 w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <div class="min-w-0">
                            <span class="block text-sm font-bold text-slate-800">${escapeHtml(ucfirst(r.name))}</span>
                            <span class="block text-[11px] text-slate-500 line-clamp-2">Define via Edit Permissions</span>
                        </div>
                    </label>
                `;
                userRolesGrid.insertAdjacentHTML('beforeend', cardHtml);

                closeRoleModal();
                window.showAdminAlert('add', data.message);
            } catch (err) {
                roleErrorsEl.innerHTML = '<p>Request failed. Please try again.</p>';
                roleErrorsEl.classList.remove('hidden');
            } finally {
                roleSubmitBtn.disabled = false;
            }
        });

        // User Modal Logic
        function getInheritedPermissions() {
            const inherited = new Set();
            getRoleCheckboxes().forEach(cb => {
                if (!cb.checked) return;
                if (cb.value === 'admin') {
                    allPermissionNames.forEach(p => inherited.add(p));
                    return;
                }
                try {
                    const perms = JSON.parse(cb.dataset.rolePerms || '[]');
                    perms.forEach(p => inherited.add(p));
                } catch (_) {}
            });
            return inherited;
        }

        function syncPermissionUI() {
            const inherited = getInheritedPermissions();

            if (inherited.size > 0) {
                rolePermsBox.classList.remove('hidden');
                rolePermsPreview.innerHTML = Array.from(inherited)
                    .map(p => `<span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-white text-indigo-700 border border-indigo-200">${escapeHtml(ucwords(p))}</span>`)
                    .join('');
            } else {
                rolePermsBox.classList.add('hidden');
                rolePermsPreview.innerHTML = '';
            }

            getRoleCheckboxes().forEach(cb => {
                const card = cb.closest('.user-role-card');
                if (card) {
                    card.classList.toggle('border-indigo-400', cb.checked);
                    card.classList.toggle('bg-indigo-50/40', cb.checked);
                }
            });

            const total = permCheckboxes.length;
            const checkedCount = permCheckboxes.filter(cb => cb.checked).length;
            selectAllCheckbox.checked = total > 0 && checkedCount === total;
            selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < total;
            selectedCountEl.textContent = `(${checkedCount}/${total})`;

            permCheckboxes.forEach(cb => {
                const card = cb.closest('.user-perm-card');
                if (!card) return;
                const badge = card.querySelector('.via-role-badge');
                const isViaRole = inherited.has(cb.value);
                if (badge) {
                    badge.classList.toggle('hidden', !isViaRole);
                }
                card.classList.toggle('border-emerald-400', cb.checked || isViaRole);
                card.classList.toggle('bg-emerald-50/40', cb.checked || isViaRole);
            });
        }

        selectAllCheckbox.addEventListener('change', () => {
            permCheckboxes.forEach(cb => {
                cb.checked = selectAllCheckbox.checked;
            });
            syncPermissionUI();
        });

        userRolesGrid.addEventListener('change', (e) => {
            if (e.target.classList.contains('user-role-checkbox')) {
                syncPermissionUI();
            }
        });
        permCheckboxes.forEach(cb => cb.addEventListener('change', syncPermissionUI));

        function openUserModal(isEdit, data = {}) {
            userMode = isEdit ? 'edit' : 'create';
            activeUserUrl = isEdit ? data.updateUrl : storeUserUrl;
            userTitleEl.textContent = isEdit ? 'Edit User & Define Permissions' : 'Add New User';
            userSubtitleEl.textContent = isEdit ? 'Update account & user-wise permissions' : 'Account Details & User Permissions';
            userSubmitBtn.textContent = isEdit ? 'Update Permissions' : 'Create User';

            userPermissionsSection.classList.remove('hidden');
            permCheckboxes.forEach(cb => {
                cb.disabled = false;
            });

            nameInput.value = data.name || '';
            emailInput.value = data.email || '';
            passInput.value = '';
            passInput.required = !isEdit;
            passInput.placeholder = isEdit ? 'Leave blank to keep current password' : 'Enter password (min 6 characters)';
            passLabel.textContent = isEdit ? 'New Password (Optional)' : 'Password';

            const selectedRoles = Array.isArray(data.roles) ? data.roles : [];
            getRoleCheckboxes().forEach(cb => {
                cb.checked = selectedRoles.includes(cb.value);
            });

            const selectedPerms = isEdit && Array.isArray(data.permissions) ? data.permissions : [];
            permCheckboxes.forEach(cb => {
                cb.checked = selectedPerms.includes(cb.value);
            });

            syncPermissionUI();

            userErrorsEl.classList.add('hidden');
            userErrorsEl.innerHTML = '';
            userModal.classList.remove('hidden');
            userModal.classList.add('flex');
            nameInput.focus();
        }

        function closeUserModal() {
            userModal.classList.add('hidden');
            userModal.classList.remove('flex');
        }

        function renderRow(u) {
            const selfBadge = u.is_self
                ? '<span class="ml-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-700">You</span>'
                : '';

            const rolesHtml = u.roles.length
                ? u.roles.map(r => `<span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">${escapeHtml(ucfirst(r))}</span>`).join('')
                : '<span class="text-xs text-slate-400">No role</span>';

            let permsHtml = '';
            if (u.roles.includes('admin')) {
                permsHtml = '<span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">All Permissions (Super Admin)</span>';
            } else if (u.effective_permissions.length) {
                permsHtml = u.effective_permissions.map(p => `<span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">${escapeHtml(ucwords(p))}</span>`).join('');
            } else {
                permsHtml = '<span class="text-xs text-slate-400">Frontend Customer Only</span>';
            }

            const deleteBtnHtml = !u.is_self
                ? `<button type="button" class="delete-user-btn px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs" data-id="${u.id}" data-delete-url="${escapeHtml(u.delete_url)}">Delete</button>`
                : '';

            return `
                <tr id="user-row-${u.id}" class="hover:bg-slate-50 align-top">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <p class="font-bold text-slate-900">${escapeHtml(u.name)} ${selfBadge}</p>
                        <p class="text-xs text-slate-500">${escapeHtml(u.email)}</p>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1.5">${rolesHtml}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1.5">${permsHtml}</div>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                        <button type="button"
                                class="edit-user-btn px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs"
                                data-id="${u.id}"
                                data-name="${escapeHtml(u.name)}"
                                data-email="${escapeHtml(u.email)}"
                                data-roles="${escapeHtml(JSON.stringify(u.roles))}"
                                data-permissions="${escapeHtml(JSON.stringify(u.direct_permissions))}"
                                data-update-url="${escapeHtml(u.update_url)}">
                            Edit Permissions
                        </button>
                        ${deleteBtnHtml}
                    </td>
                </tr>
            `;
        }

        document.getElementById('open-add-user').addEventListener('click', () => openUserModal(false));
        document.getElementById('close-user-modal').addEventListener('click', closeUserModal);
        document.getElementById('cancel-user-modal').addEventListener('click', closeUserModal);
        userModal.addEventListener('click', (e) => {
            if (e.target === userModal) closeUserModal();
        });

        tbody.addEventListener('click', async (e) => {
            const editBtn = e.target.closest('.edit-user-btn');
            if (editBtn) {
                let roles = [];
                let perms = [];
                try {
                    roles = JSON.parse(editBtn.dataset.roles || '[]');
                    perms = JSON.parse(editBtn.dataset.permissions || '[]');
                } catch (_) {}

                openUserModal(true, {
                    id: editBtn.dataset.id,
                    name: editBtn.dataset.name,
                    email: editBtn.dataset.email,
                    roles,
                    permissions: perms,
                    updateUrl: editBtn.dataset.updateUrl,
                });
                return;
            }

            const deleteBtn = e.target.closest('.delete-user-btn');
            if (deleteBtn) {
                const confirmed = await window.confirmAdminDelete(
                    'Delete User?',
                    'This user account will be permanently deleted.'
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
                    document.getElementById(`user-row-${deleteBtn.dataset.id}`)?.remove();
                    window.showAdminAlert('delete', json.message || 'User deleted.');
                } else {
                    window.showAdminAlert('error', json.message || 'Could not delete user.');
                }
            }
        });

        userForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            userErrorsEl.classList.add('hidden');
            userErrorsEl.innerHTML = '';
            userSubmitBtn.disabled = true;

            const payload = new FormData(userForm);
            if (!passInput.value.trim()) {
                payload.delete('password');
            }
            if (userMode === 'edit') {
                payload.append('_method', 'PUT');
            }

            try {
                const res = await fetch(activeUserUrl, {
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
                    userErrorsEl.innerHTML = msgs.map(m => `<p>${escapeHtml(m)}</p>`).join('');
                    userErrorsEl.classList.remove('hidden');
                    return;
                }

                document.getElementById('users-empty-row')?.remove();
                const rowHtml = renderRow(data.user);
                if (userMode === 'edit') {
                    const existing = document.getElementById(`user-row-${data.user.id}`);
                    if (existing) existing.outerHTML = rowHtml;
                } else {
                    tbody.insertAdjacentHTML('afterbegin', rowHtml);
                }

                closeUserModal();
                window.showAdminAlert(userMode === 'edit' ? 'update' : 'add', data.message);
            } catch (err) {
                userErrorsEl.innerHTML = '<p>Request failed. Please try again.</p>';
                userErrorsEl.classList.remove('hidden');
            } finally {
                userSubmitBtn.disabled = false;
            }
        });
    })();
</script>
@endpush
