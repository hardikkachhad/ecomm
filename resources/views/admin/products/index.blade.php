@extends('layouts.admin')

@section('title', 'Products - Admin | GAP Publications House')
@section('header', 'Products')

@section('content')
<div id="products-list-view" class="space-y-6 transition-all duration-200">
<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-3">
        <h2 class="text-lg font-extrabold text-slate-900">Products Catalog</h2>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/70">{{ $products->total() }} Products</span>
    </div>
    <button type="button" id="open-add-product"
            class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-orange-500 hover:from-blue-700 hover:to-orange-600 text-white text-sm font-bold shadow-sm transition">
        + Add Product
    </button>
</div>

@include('admin.partials.table-toolbar', [
    'action' => route('admin.products.index'),
    'searchPlaceholder' => 'Search products by name, category, or description...',
    'sortOptions' => [
        'sort_order' => 'Display Order (1-4 Slider)',
        'id' => 'Latest ID',
        'name' => 'Product Name',
        'price' => 'Price',
        'stock' => 'Stock',
        'is_active' => 'Status',
        'created_at' => 'Created Date',
    ],
    'defaultSort' => 'sort_order',
    'defaultDir' => 'asc',
    'defaultPerPage' => 10,
])

<div class="bg-blue-50/70 border border-blue-200 rounded-2xl px-4 py-2.5 text-xs text-blue-800 flex flex-wrap items-center justify-between gap-2">
    <span>Drag &amp; drop product rows to set order <strong>#1 to #4</strong> — those top 4 active products automatically show in the storefront slider.</span>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs whitespace-nowrap">
                <tr>
                    <th class="px-3 py-3 w-10">Drag</th>
                    <th class="px-3 py-3">Order</th>
                    <th class="px-4 py-3">Product</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Price</th>
                    <th class="px-4 py-3">Stock</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="products-tbody" class="divide-y divide-slate-100">
                @forelse($products as $product)
                    @php
                        $displayOrder = $product->sort_order > 0 ? $product->sort_order : (($products->firstItem() ?? 1) + $loop->index);
                    @endphp
                    <tr id="product-row-{{ $product->id }}" draggable="true" data-id="{{ $product->id }}"
                        class="product-draggable-row hover:bg-slate-50 align-middle transition cursor-grab active:cursor-grabbing">
                        <td class="px-3 py-3 text-slate-400 select-none whitespace-nowrap" title="Drag to reorder">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M7 4a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 13a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3z"/>
                            </svg>
                        </td>
                        <td class="product-order-cell px-3 py-3 whitespace-nowrap">
                            <span class="font-bold text-slate-700">#{{ $displayOrder }}</span>
                            @if($displayOrder <= 4)
                                <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-50 text-orange-700 border border-orange-200">Slider</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 min-w-[220px]">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-xl object-cover bg-slate-100 shrink-0">
                                <div class="min-w-0 max-w-sm">
                                    <p class="font-bold text-slate-900">{{ $product->name }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ trim(strip_tags($product->description ?? '')) ?: '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-medium text-slate-700 whitespace-nowrap">{{ $product->category?->name ?? '-' }}</td>
                        <td class="px-4 py-3 font-bold text-slate-900 whitespace-nowrap">₹{{ number_format($product->price, 2) }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $product->stock }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <button type="button"
                                    class="toggle-product-status-btn inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition cursor-pointer {{ $product->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200' }}"
                                    data-toggle-url="{{ route('admin.products.toggle-status', $product) }}"
                                    title="Click to toggle status">
                                <span class="w-1.5 h-1.5 rounded-full {{ $product->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-2">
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
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr id="products-empty-row">
                        <td colspan="8" class="px-4 py-8 text-center text-slate-500">No products yet. Click "+ Add Product" to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    @include('partials.pagination', ['paginator' => $products])
</div>
</div>

<div id="product-form-section" class="hidden transition-all duration-200 overflow-x-hidden">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 sm:py-5 bg-gradient-to-r from-blue-600 to-orange-500 text-white flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold text-lg">+</div>
                <div>
                    <h2 id="product-form-title" class="text-lg font-extrabold">Add New Product</h2>
                    <p class="text-xs text-blue-100">Product Information</p>
                </div>
            </div>
            <button type="button" id="close-product-form"
                    class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold transition">
                &larr; Back to Products
            </button>
        </div>

        <form id="product-inline-form" enctype="multipart/form-data" class="p-6 space-y-5">
            <div id="product-form-errors" class="hidden rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-800 space-y-1"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="modal-product-category" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Category</label>
                    <select id="modal-product-category" name="category_id" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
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
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="modal-product-price" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Price (₹)</label>
                    <input id="modal-product-price" type="number" step="0.01" min="0.01" name="price" required
                           placeholder="e.g. 1499.00"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>

                <div>
                    <label for="modal-product-stock" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Stock Quantity</label>
                    <input id="modal-product-stock" type="number" min="0" name="stock" value="10" required
                           placeholder="e.g. 25"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>

            <div>
                <label for="modal-product-description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Product Details / Description</label>
                <style>
                    @keyframes productPanelIn {
                        from { opacity: 0; transform: translateY(10px); }
                        to { opacity: 1; transform: translateY(0); }
                    }
                    #product-form-section:not(.hidden),
                    #products-list-view:not(.hidden) {
                        animation: productPanelIn 220ms cubic-bezier(0.16, 1, 0.3, 1);
                    }
                    #product-form-section .ck.ck-editor {
                        max-width: 100%;
                    }
                    #product-form-section .ck.ck-toolbar .ck-toolbar__items {
                        flex-wrap: wrap !important;
                    }
                    #product-form-section .ck-editor__editable_inline {
                        min-height: 220px;
                    }
                    .ck.ck-powered-by,
                    .ck.ck-powered-by-balloon {
                        display: none !important;
                    }
                </style>
                <textarea id="modal-product-description" name="description" rows="4"
                          placeholder="Enter product features, material, and details..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 bg-slate-50 p-3.5 rounded-2xl border border-slate-200">
                <img id="modal-product-preview" src="" alt="Preview" class="hidden w-16 h-16 rounded-xl object-cover bg-white border border-slate-200 shrink-0">
                <div class="flex-1 min-w-0">
                    <label for="modal-product-image" id="modal-product-image-label" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Product Image</label>
                    <input id="modal-product-image" type="file" name="image" accept="image/*"
                           class="w-full px-3 py-1.5 rounded-xl border border-slate-300 bg-white text-sm">
                </div>
            </div>

            <label class="inline-flex items-center gap-2.5 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer">
                <input id="modal-product-active" type="checkbox" name="is_active" value="1" checked
                       class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span class="text-sm font-semibold text-slate-700">Show product on storefront</span>
            </label>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 sm:gap-3 pt-3 border-t border-slate-100">
                <button type="button" id="cancel-product-form" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition">
                    Cancel
                </button>
                <button type="submit" id="product-submit-btn" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition">
                    Save Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    (function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const storeUrl = @json(route('admin.products.store'));
        const reorderUrl = @json(route('admin.products.reorder'));
        const pageOffset = Number(@json(max(0, ($products->firstItem() ?? 1) - 1)));

        const productsListView = document.getElementById('products-list-view');
        const formSection = document.getElementById('product-form-section');
        const form = document.getElementById('product-inline-form');
        const titleEl = document.getElementById('product-form-title');
        const submitBtn = document.getElementById('product-submit-btn');
        const errorsEl = document.getElementById('product-form-errors');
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
        let ckInstance = null;
        let ckInitPromise = null;

        function stripHtml(html) {
            if (!html) return '';
            const tmp = document.createElement('div');
            tmp.innerHTML = html;
            return (tmp.textContent || tmp.innerText || '').trim();
        }

        async function ensureCkEditor() {
            if (ckInstance) return ckInstance;
            if (ckInitPromise) return ckInitPromise;
            if (typeof window.ClassicEditor === 'undefined') return null;

            ckInitPromise = window.ClassicEditor.create(descInput, {
                placeholder: 'Enter product features, material, specifications, and details...',
            }).then(editor => {
                ckInstance = editor;
                return editor;
            }).catch(() => null);

            return ckInitPromise;
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        async function openFormSection(isEdit, data = {}) {
            mode = isEdit ? 'edit' : 'create';
            activeUrl = isEdit ? data.updateUrl : storeUrl;
            titleEl.textContent = isEdit ? 'Edit Product' : 'Add New Product';
            submitBtn.textContent = isEdit ? 'Update Product' : 'Save Product';
            document.title = (isEdit ? 'Edit Product' : 'Add New Product') + ' - Admin | GAP Publications House';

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

            productsListView.classList.add('hidden');
            formSection.classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            setTimeout(() => nameInput.focus({ preventScroll: true }), 80);

            const editor = await ensureCkEditor();
            if (editor) {
                editor.setData(data.description || '');
            }
        }

        function closeFormSection() {
            formSection.classList.add('hidden');
            productsListView.classList.remove('hidden');
            document.title = 'Products - Admin | GAP Publications House';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function orderCellHtml(orderNum) {
            const num = Number(orderNum || 0);
            const sliderBadge = num > 0 && num <= 4
                ? '<span class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-50 text-orange-700 border border-orange-200">Slider</span>'
                : '';
            return `<span class="font-bold text-slate-700">#${num}</span>${sliderBadge}`;
        }

        function refreshOrderCells() {
            Array.from(tbody.querySelectorAll('tr.product-draggable-row')).forEach((row, index) => {
                const newOrder = pageOffset + index + 1;
                const cell = row.querySelector('.product-order-cell');
                if (cell) cell.innerHTML = orderCellHtml(newOrder);
            });
        }

        function renderRow(p) {
            const statusClass = p.is_active
                ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100'
                : 'bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200';
            const dotClass = p.is_active ? 'bg-emerald-500' : 'bg-slate-400';
            const statusLabel = p.is_active ? 'Active' : 'Inactive';

            return `
                <tr id="product-row-${p.id}" draggable="true" data-id="${p.id}"
                    class="product-draggable-row hover:bg-slate-50 align-middle transition cursor-grab active:cursor-grabbing">
                    <td class="px-3 py-3 text-slate-400 select-none whitespace-nowrap" title="Drag to reorder">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M7 4a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 13a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3z"/>
                        </svg>
                    </td>
                    <td class="product-order-cell px-3 py-3 whitespace-nowrap">${orderCellHtml(p.sort_order)}</td>
                    <td class="px-4 py-3 min-w-[220px]">
                        <div class="flex items-center gap-3">
                            <img src="${escapeHtml(p.image_url)}" alt="${escapeHtml(p.name)}" class="w-12 h-12 rounded-xl object-cover bg-slate-100 shrink-0">
                            <div class="min-w-0 max-w-sm">
                                <p class="font-bold text-slate-900">${escapeHtml(p.name)}</p>
                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">${escapeHtml(stripHtml(p.description) || '-')}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-700 whitespace-nowrap">${escapeHtml(p.category_name)}</td>
                    <td class="px-4 py-3 font-bold text-slate-900 whitespace-nowrap">${escapeHtml(p.formatted_price)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${Number(p.stock)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <button type="button"
                                class="toggle-product-status-btn inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition cursor-pointer ${statusClass}"
                                data-toggle-url="${escapeHtml(p.toggle_url)}"
                                title="Click to toggle status">
                            <span class="w-1.5 h-1.5 rounded-full ${dotClass}"></span>
                            ${statusLabel}
                        </button>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-2">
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
                        </div>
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

        document.getElementById('open-add-product').addEventListener('click', () => openFormSection(false));
        document.getElementById('close-product-form').addEventListener('click', closeFormSection);
        document.getElementById('cancel-product-form').addEventListener('click', closeFormSection);

        tbody.addEventListener('click', async (e) => {
            const toggleBtn = e.target.closest('.toggle-product-status-btn');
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
                        const row = document.getElementById(`product-row-${json.product.id}`);
                        if (row) row.outerHTML = renderRow(json.product);
                        window.showAdminAlert('update', json.message);
                    } else {
                        window.showAdminAlert('error', json.message || 'Could not update status.');
                    }
                } finally {
                    toggleBtn.disabled = false;
                }
                return;
            }

            const editBtn = e.target.closest('.edit-product-btn');
            if (editBtn) {
                openFormSection(true, {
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
                    refreshOrderCells();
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

            if (ckInstance) {
                descInput.value = ckInstance.getData();
            }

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
                    refreshOrderCells();
                } else {
                    tbody.insertAdjacentHTML('afterbegin', rowHtml);
                    refreshOrderCells();
                }

                closeFormSection();
                window.showAdminAlert(mode === 'edit' ? 'update' : 'add', data.message);
            } catch (err) {
                errorsEl.innerHTML = '<p>Request failed. Please try again.</p>';
                errorsEl.classList.remove('hidden');
            } finally {
                submitBtn.disabled = false;
            }
        });


        let draggedRow = null;
        let initialOrderSnapshot = '';

        function getOrderedIds() {
            return Array.from(tbody.querySelectorAll('tr.product-draggable-row'))
                .map(row => Number(row.dataset.id))
                .filter(Boolean);
        }

        tbody.addEventListener('dragstart', (e) => {
            if (e.target.closest('button')) {
                e.preventDefault();
                return;
            }
            const row = e.target.closest('tr.product-draggable-row');
            if (!row) return;

            draggedRow = row;
            initialOrderSnapshot = JSON.stringify(getOrderedIds());
            row.classList.add('opacity-50', 'bg-blue-50');
            if (e.dataTransfer) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', row.dataset.id || '');
            }
        });

        tbody.addEventListener('dragover', (e) => {
            e.preventDefault();
            if (!draggedRow) return;

            const targetRow = e.target.closest('tr.product-draggable-row');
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
            draggedRow.classList.remove('opacity-50', 'bg-blue-50');
            draggedRow = null;

            const orderedIds = getOrderedIds();
            if (JSON.stringify(orderedIds) === initialOrderSnapshot || orderedIds.length === 0) {
                return;
            }

            refreshOrderCells();

            try {
                const res = await fetch(reorderUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ ordered_ids: orderedIds, offset: pageOffset }),
                });

                const data = await res.json();
                if (res.ok) {
                    window.showAdminAlert('update', data.message || 'Product display order updated.');
                } else {
                    window.showAdminAlert('error', data.message || 'Could not save order.');
                }
            } catch (err) {
                window.showAdminAlert('error', 'Network error while updating product order.');
            }
        });
    })();
</script>
@endpush
