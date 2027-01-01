@extends('layouts.admin')

@section('title', 'Products - Admin')
@section('header', 'Products')

@section('content')
<div class="flex items-center justify-between">
    <div class="flex items-center gap-3">
        <h2 class="text-lg font-extrabold text-slate-900">Products Catalog</h2>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">{{ $products->total() }} Products</span>
    </div>
    <button type="button" id="open-add-product"
            class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm transition">
        + Add Product
    </button>
</div>

@include('admin.partials.table-toolbar', [
    'action' => route('admin.products.index'),
    'searchPlaceholder' => 'Search products by name, category, or description...',
    'sortOptions' => [
        'id' => 'Latest ID',
        'name' => 'Product Name',
        'price' => 'Price',
        'stock' => 'Stock',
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
                    <th class="px-6 py-3">Product</th>
                    <th class="px-6 py-3">Category</th>
                    <th class="px-6 py-3">Price</th>
                    <th class="px-6 py-3">Stock</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="products-tbody" class="divide-y divide-slate-100">
                @forelse($products as $product)
                    <tr id="product-row-{{ $product->id }}" class="hover:bg-slate-50">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-xl object-cover bg-slate-100">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $product->name }}</p>
                                    <p class="text-xs text-slate-500 max-w-xs truncate">{{ $product->description ?: '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3 font-medium text-slate-700">{{ $product->category?->name ?? '-' }}</td>
                        <td class="px-6 py-3 font-bold text-slate-900">₹{{ number_format($product->price, 2) }}</td>
                        <td class="px-6 py-3">{{ $product->stock }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $product->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-right space-x-2 whitespace-nowrap">
                            <button type="button"
                                    class="edit-product-btn px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs"
                                    data-id="{{ $product->id }}"
                                    data-category-id="{{ $product->category_id }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ number_format((float) $product->price, 2, '.', '') }}"
                                    data-stock="{{ $product->stock }}"
                                    data-description="{{ $product->description ?? '' }}"
                                    data-is-active="{{ $product->is_active ? '1' : '0' }}"
                                    data-image-url="{{ $product->image_url }}"
                                    data-update-url="{{ route('admin.products.update', $product) }}">
                                Edit
                            </button>
                            <button type="button"
                                    class="delete-product-btn px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs"
                                    data-id="{{ $product->id }}"
                                    data-delete-url="{{ route('admin.products.destroy', $product) }}">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr id="products-empty-row">
                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">No products yet. Click "+ Add Product" to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    @include('partials.pagination', ['paginator' => $products])
</div>

<!-- Add / Edit Product Popup Modal -->
<div id="product-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-2xl overflow-hidden my-8">
        <div class="px-6 py-5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold text-lg">+</div>
                <div>
                    <h2 id="product-modal-title" class="text-lg font-extrabold">Add New Product</h2>
                    <p class="text-xs text-indigo-100">Product Information</p>
                </div>
            </div>
            <button type="button" id="close-product-modal" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xl font-bold transition">&times;</button>
        </div>

        <form id="product-modal-form" enctype="multipart/form-data" class="p-6 space-y-4">
            <div id="product-modal-errors" class="hidden rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-800 space-y-1"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="modal-product-category" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Category</label>
                    <select id="modal-product-category" name="category_id" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="modal-product-name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Product Name</label>
                    <input id="modal-product-name" type="text" name="name" required
                           placeholder="e.g. Wireless Headphones"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="modal-product-price" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Price (₹)</label>
                    <input id="modal-product-price" type="number" step="0.01" min="0.01" name="price" required
                           placeholder="e.g. 1499.00"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>

                <div>
                    <label for="modal-product-stock" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Stock Quantity</label>
                    <input id="modal-product-stock" type="number" min="0" name="stock" value="10" required
                           placeholder="e.g. 25"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>
            </div>

            <div>
                <label for="modal-product-description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Product Details / Description</label>
                <textarea id="modal-product-description" name="description" rows="3"
                          placeholder="Enter product features, material, and details..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"></textarea>
            </div>

            <div class="flex items-center gap-4 bg-slate-50 p-3.5 rounded-2xl border border-slate-200">
                <img id="modal-product-preview" src="" alt="Preview" class="hidden w-16 h-16 rounded-xl object-cover bg-white border border-slate-200 shrink-0">
                <div class="flex-1">
                    <label for="modal-product-image" id="modal-product-image-label" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Product Image</label>
                    <input id="modal-product-image" type="file" name="image" accept="image/*"
                           class="w-full px-3 py-1.5 rounded-xl border border-slate-300 bg-white text-sm">
                </div>
            </div>

            <label class="inline-flex items-center gap-2.5 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer">
                <input id="modal-product-active" type="checkbox" name="is_active" value="1" checked
                       class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                <span class="text-sm font-semibold text-slate-700">Show product on storefront</span>
            </label>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" id="cancel-product-modal" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition">
                    Cancel
                </button>
                <button type="submit" id="product-submit-btn" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-sm transition">
                    Save Product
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
        const storeUrl = @json(route('admin.products.store'));

        const modal = document.getElementById('product-modal');
        const form = document.getElementById('product-modal-form');
        const titleEl = document.getElementById('product-modal-title');
        const submitBtn = document.getElementById('product-submit-btn');
        const errorsEl = document.getElementById('product-modal-errors');
        const tbody = document.getElementById('products-tbody');

        const catInput = document.getElementById('modal-product-category');
        const nameInput = document.getElementById('modal-product-name');
        const priceInput = document.getElementById('modal-product-price');
        const stockInput = document.getElementById('modal-product-stock');
        const descInput = document.getElementById('modal-product-description');
        const imageInput = document.getElementById('modal-product-image');
        const imageLabel = document.getElementById('modal-product-image-label');
        const previewImg = document.getElementById('modal-product-preview');
        const activeInput = document.getElementById('modal-product-active');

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
            titleEl.textContent = isEdit ? 'Edit Product' : 'Add New Product';
            submitBtn.textContent = isEdit ? 'Update Product' : 'Save Product';

            catInput.value = data.categoryId || '';
            nameInput.value = data.name || '';
            priceInput.value = data.price || '';
            stockInput.value = data.stock ?? '10';
            descInput.value = data.description || '';
            activeInput.checked = isEdit ? data.isActive === '1' : true;
            imageInput.value = '';
            imageInput.required = !isEdit;
            imageLabel.textContent = isEdit ? 'Change Image (Optional)' : 'Product Image';

            if (isEdit && data.imageUrl) {
                previewImg.src = data.imageUrl;
                previewImg.classList.remove('hidden');
            } else {
                previewImg.classList.add('hidden');
            }

            errorsEl.classList.add('hidden');
            errorsEl.innerHTML = '';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            nameInput.focus();
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function renderRow(p) {
            const statusClass = p.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500';
            const statusLabel = p.is_active ? 'Active' : 'Hidden';

            return `
                <tr id="product-row-${p.id}" class="hover:bg-slate-50">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            <img src="${escapeHtml(p.image_url)}" alt="${escapeHtml(p.name)}" class="w-12 h-12 rounded-xl object-cover bg-slate-100">
                            <div>
                                <p class="font-bold text-slate-900">${escapeHtml(p.name)}</p>
                                <p class="text-xs text-slate-500 max-w-xs truncate">${escapeHtml(p.description || '-')}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3 font-medium text-slate-700">${escapeHtml(p.category_name)}</td>
                    <td class="px-6 py-3 font-bold text-slate-900">${escapeHtml(p.formatted_price)}</td>
                    <td class="px-6 py-3">${Number(p.stock)}</td>
                    <td class="px-6 py-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold ${statusClass}">${statusLabel}</span>
                    </td>
                    <td class="px-6 py-3 text-right space-x-2 whitespace-nowrap">
                        <button type="button"
                                class="edit-product-btn px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs"
                                data-id="${p.id}"
                                data-category-id="${p.category_id}"
                                data-name="${escapeHtml(p.name)}"
                                data-price="${escapeHtml(p.price)}"
                                data-stock="${Number(p.stock)}"
                                data-description="${escapeHtml(p.description)}"
                                data-is-active="${p.is_active ? '1' : '0'}"
                                data-image-url="${escapeHtml(p.image_url)}"
                                data-update-url="${escapeHtml(p.update_url)}">
                            Edit
                        </button>
                        <button type="button"
                                class="delete-product-btn px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs"
                                data-id="${p.id}"
                                data-delete-url="${escapeHtml(p.delete_url)}">
                            Delete
                        </button>
                    </td>
                </tr>
            `;
        }

        imageInput.addEventListener('change', () => {
            const file = imageInput.files?.[0];
            if (file) {
                previewImg.src = URL.createObjectURL(file);
                previewImg.classList.remove('hidden');
            }
        });

        document.getElementById('open-add-product').addEventListener('click', () => openModal(false));
        document.getElementById('close-product-modal').addEventListener('click', closeModal);
        document.getElementById('cancel-product-modal').addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        tbody.addEventListener('click', async (e) => {
            const editBtn = e.target.closest('.edit-product-btn');
            if (editBtn) {
                openModal(true, {
                    id: editBtn.dataset.id,
                    categoryId: editBtn.dataset.categoryId,
                    name: editBtn.dataset.name,
                    price: editBtn.dataset.price,
                    stock: editBtn.dataset.stock,
                    description: editBtn.dataset.description,
                    isActive: editBtn.dataset.isActive,
                    imageUrl: editBtn.dataset.imageUrl,
                    updateUrl: editBtn.dataset.updateUrl,
                });
                return;
            }

            const deleteBtn = e.target.closest('.delete-product-btn');
            if (deleteBtn) {
                const confirmed = await window.confirmAdminDelete(
                    'Delete Product?',
                    'Are you sure you want to delete this product?'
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
                    document.getElementById(`product-row-${deleteBtn.dataset.id}`)?.remove();
                    window.showAdminAlert('delete', json.message || 'Product deleted successfully.');
                } else {
                    window.showAdminAlert('error', json.message || 'Could not delete product.');
                }
            }
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            errorsEl.classList.add('hidden');
            errorsEl.innerHTML = '';
            submitBtn.disabled = true;

            const payload = new FormData(form);
            if (!imageInput.files?.length) {
                payload.delete('image');
            }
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

                document.getElementById('products-empty-row')?.remove();
                const rowHtml = renderRow(data.product);

                if (mode === 'edit') {
                    const existing = document.getElementById(`product-row-${data.product.id}`);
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
