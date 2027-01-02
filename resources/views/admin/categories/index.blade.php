@extends('layouts.admin')

@section('title', 'Categories - Admin | GAP Publications House')
@section('header', 'Categories')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-3">
        <h2 class="text-lg font-extrabold text-slate-900">Categories List</h2>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/70">{{ $categories->total() }} Categories</span>
    </div>
    <button type="button" id="open-add-category"
            class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-orange-500 hover:from-blue-700 hover:to-orange-600 text-white text-sm font-bold shadow-sm transition">
        + Add Category
    </button>
</div>

@include('admin.partials.table-toolbar', [
    'action' => route('admin.categories.index'),
    'searchPlaceholder' => 'Search categories by name, slug, or description...',
    'sortOptions' => [
        'id' => 'Latest ID',
        'name' => 'Name',
        'products_count' => 'Products Count',
        'is_active' => 'Status',
        'created_at' => 'Created Date',
    ],
    'defaultSort' => 'id',
    'defaultDir' => 'desc',
])

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs whitespace-nowrap">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Products</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="categories-tbody" class="divide-y divide-slate-100">
                @forelse($categories as $category)
                    <tr id="category-row-{{ $category->id }}" class="hover:bg-slate-50 align-middle">
                        <td class="px-4 py-3 text-slate-500 whitespace-nowrap">#{{ $category->id }}</td>
                        <td class="px-4 py-3 font-bold text-slate-900">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $category->slug }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700">
                                {{ $category->products_count }}
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <button type="button"
                                    class="toggle-category-status-btn inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition cursor-pointer {{ $category->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200' }}"
                                    data-toggle-url="{{ route('admin.categories.toggle-status', $category) }}"
                                    title="Click to toggle status">
                                <span class="w-1.5 h-1.5 rounded-full {{ $category->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-2">
                                <button type="button"
                                        class="edit-category-btn px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs"
                                        data-id="{{ $category->id }}"
                                        data-name="{{ $category->name }}"
                                        data-description="{{ $category->description ?? '' }}"
                                        data-is-active="{{ $category->is_active ? '1' : '0' }}"
                                        data-update-url="{{ route('admin.categories.update', $category) }}">
                                    Edit
                                </button>
                                <button type="button"
                                        class="delete-category-btn px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs"
                                        data-id="{{ $category->id }}"
                                        data-delete-url="{{ route('admin.categories.destroy', $category) }}">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr id="categories-empty-row">
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">No categories found. Click "+ Add Category" to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    @include('partials.pagination', ['paginator' => $categories])
</div>

<div id="category-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-r from-blue-600 to-orange-500 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold text-lg">+</div>
                <div>
                    <h2 id="category-modal-title" class="text-lg font-extrabold">Add New Category</h2>
                    <p class="text-xs text-blue-100">Category Information</p>
                </div>
            </div>
            <button type="button" id="close-category-modal" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xl font-bold transition">&times;</button>
        </div>

        <form id="category-modal-form" class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4">
            <div id="category-modal-errors" class="hidden rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-800 space-y-1"></div>

            <div>
                <label for="modal-category-name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Category Name</label>
                <input id="modal-category-name" type="text" name="name" required
                       placeholder="e.g. Electronics, Fashion, Home"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>

            <div>
                <label for="modal-category-description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Description (Optional)</label>
                <textarea id="modal-category-description" name="description" rows="4"
                          placeholder="Enter category description..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
            </div>

            <label class="inline-flex items-center gap-2.5 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer">
                <input id="modal-category-active" type="checkbox" name="is_active" value="1" checked
                       class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span class="text-sm font-semibold text-slate-700">Active (Show category on storefront)</span>
            </label>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 sm:gap-3 pt-3 border-t border-slate-100">
                <button type="button" id="cancel-category-modal" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition">
                    Cancel
                </button>
                <button type="submit" id="category-submit-btn" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition">
                    Save Category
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
        const storeUrl = @json(route('admin.categories.store'));
        const updateBaseUrl = @json(url('admin/categories'));

        const modal = document.getElementById('category-modal');
        const form = document.getElementById('category-modal-form');
        const titleEl = document.getElementById('category-modal-title');
        const submitBtn = document.getElementById('category-submit-btn');
        const errorsEl = document.getElementById('category-modal-errors');
        const nameInput = document.getElementById('modal-category-name');
        const descInput = document.getElementById('modal-category-description');
        const activeInput = document.getElementById('modal-category-active');
        const tbody = document.getElementById('categories-tbody');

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
            titleEl.textContent = isEdit ? 'Edit Category' : 'Add New Category';
            submitBtn.textContent = isEdit ? 'Update Category' : 'Save Category';
            nameInput.value = data.name || '';
            descInput.value = data.description || '';
            activeInput.checked = isEdit ? data.isActive === '1' : true;
            errorsEl.classList.add('hidden');
            errorsEl.innerHTML = '';
            window.openAdminModal(modal, nameInput);
        }

        function closeModal() {
            window.closeAdminModal(modal);
        }

        function renderRow(cat) {
            const updateUrl = cat.update_url || `${updateBaseUrl}/${cat.id}`;
            const deleteUrl = cat.delete_url || updateUrl;
            const toggleUrl = cat.toggle_url || `${updateUrl}/toggle-status`;
            const statusClass = cat.is_active
                ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100'
                : 'bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200';
            const dotClass = cat.is_active ? 'bg-emerald-500' : 'bg-slate-400';
            const statusLabel = cat.is_active ? 'Active' : 'Inactive';

            return `
                <tr id="category-row-${cat.id}" class="hover:bg-slate-50 align-middle">
                    <td class="px-4 py-3 text-slate-500 whitespace-nowrap">#${cat.id}</td>
                    <td class="px-4 py-3 font-bold text-slate-900">${escapeHtml(cat.name)}</td>
                    <td class="px-4 py-3 text-slate-500">${escapeHtml(cat.slug)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700">
                            ${Number(cat.products_count ?? 0)}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <button type="button"
                                class="toggle-category-status-btn inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition cursor-pointer ${statusClass}"
                                data-toggle-url="${escapeHtml(toggleUrl)}"
                                title="Click to toggle status">
                            <span class="w-1.5 h-1.5 rounded-full ${dotClass}"></span>
                            ${statusLabel}
                        </button>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-2">
                            <button type="button"
                                    class="edit-category-btn px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs"
                                    data-id="${cat.id}"
                                    data-name="${escapeHtml(cat.name)}"
                                    data-description="${escapeHtml(cat.description || '')}"
                                    data-is-active="${cat.is_active ? '1' : '0'}"
                                    data-update-url="${escapeHtml(updateUrl)}">
                                Edit
                            </button>
                            <button type="button"
                                    class="delete-category-btn px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs"
                                    data-id="${cat.id}"
                                    data-delete-url="${escapeHtml(deleteUrl)}">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }

        document.getElementById('open-add-category').addEventListener('click', () => openModal(false));
        document.getElementById('close-category-modal').addEventListener('click', closeModal);
        document.getElementById('cancel-category-modal').addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        tbody.addEventListener('click', async (e) => {
            const toggleBtn = e.target.closest('.toggle-category-status-btn');
            if (toggleBtn) {
                toggleBtn.disabled = true;
                try {
                    const res = await fetch(toggleBtn.dataset.toggleUrl, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                    });
                    const json = await res.json();
                    if (res.ok) {
                        const row = document.getElementById(`category-row-${json.category.id}`);
                        if (row) row.outerHTML = renderRow(json.category);
                        window.showAdminAlert('update', json.message);
                    } else {
                        window.showAdminAlert('error', json.message || 'Could not update status.');
                    }
                } finally {
                    toggleBtn.disabled = false;
                }
                return;
            }

            const editBtn = e.target.closest('.edit-category-btn');
            if (editBtn) {
                openModal(true, {
                    id: editBtn.dataset.id,
                    name: editBtn.dataset.name,
                    description: editBtn.dataset.description,
                    isActive: editBtn.dataset.isActive,
                    updateUrl: editBtn.dataset.updateUrl,
                });
                return;
            }

            const deleteBtn = e.target.closest('.delete-category-btn');
            if (deleteBtn) {
                const confirmed = await window.confirmAdminDelete(
                    'Delete Category?',
                    'This will permanently delete this category and its products.'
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
                    document.getElementById(`category-row-${deleteBtn.dataset.id}`)?.remove();
                    window.showAdminAlert('delete', json.message || 'Category deleted successfully.');
                } else {
                    window.showAdminAlert('error', json.message || 'Could not delete category.');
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

                document.getElementById('categories-empty-row')?.remove();
                const rowHtml = renderRow(data.category);

                if (mode === 'edit') {
                    const existing = document.getElementById(`category-row-${data.category.id}`);
                    if (existing) {
                        existing.outerHTML = rowHtml;
                    }
                } else {
                    tbody.insertAdjacentHTML('afterbegin', rowHtml);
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
