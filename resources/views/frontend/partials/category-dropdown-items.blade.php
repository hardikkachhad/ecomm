<div class="bg-gradient-to-r from-blue-600 to-orange-500 px-4 py-2 text-[11px] font-bold uppercase tracking-wider text-white">
    Browse Categories
</div>
<div class="divide-y divide-slate-200 max-h-72 overflow-y-auto">
    <button type="button"
            class="category-option-btn group w-full px-4 py-2.5 text-left text-sm flex items-center justify-between transition-colors hover:bg-orange-500 hover:text-white {{ $currentHeaderCategorySlug === '' ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 font-medium' }}"
            data-slug=""
            data-label="All Categories">
        <span class="flex items-center gap-2.5 truncate">
            <span class="category-option-dot w-2 h-2 rounded-full shrink-0 transition-colors {{ $currentHeaderCategorySlug === '' ? 'bg-orange-500 group-hover:bg-white' : 'bg-blue-300 group-hover:bg-white' }}"></span>
            <span class="truncate">All Categories</span>
        </span>
        <svg class="w-3.5 h-3.5 opacity-60 group-hover:opacity-100 group-hover:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    @foreach($headerCategories ?? [] as $headerCategory)
        <button type="button"
                class="category-option-btn group w-full px-4 py-2.5 text-left text-sm flex items-center justify-between transition-colors hover:bg-orange-500 hover:text-white {{ $currentHeaderCategorySlug === $headerCategory->slug ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 font-medium' }}"
                data-slug="{{ $headerCategory->slug }}"
                data-label="{{ $headerCategory->name }}">
            <span class="flex items-center gap-2.5 truncate">
                <span class="category-option-dot w-2 h-2 rounded-full shrink-0 transition-colors {{ $currentHeaderCategorySlug === $headerCategory->slug ? 'bg-orange-500 group-hover:bg-white' : 'bg-blue-300 group-hover:bg-white' }}"></span>
                <span class="truncate">{{ $headerCategory->name }}</span>
            </span>
            <svg class="w-3.5 h-3.5 opacity-60 group-hover:opacity-100 group-hover:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    @endforeach
</div>
