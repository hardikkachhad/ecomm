@php
    $currentSearch = request('search', '');
    $currentSort = request('sort', $defaultSort ?? 'id');
    $currentDir = request('dir', $defaultDir ?? 'desc');
    $currentPerPage = (int) request('per_page', $defaultPerPage ?? 5);
    $hasFilters = $currentSearch !== '' || request()->has('sort') || request()->has('dir') || request()->has('per_page');
@endphp

<form action="{{ $action }}" method="GET"
      class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col lg:flex-row lg:items-center gap-3">
    <div class="relative flex-1 min-w-0">
        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
        </svg>
        <input type="text" name="search" value="{{ $currentSearch }}"
               placeholder="{{ $searchPlaceholder ?? 'Search records...' }}"
               class="w-full pl-10 pr-4 py-2 text-sm rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
    </div>

    <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2">
        <select name="sort" onchange="this.form.submit()"
                class="w-full sm:w-auto px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white font-medium text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
            @foreach($sortOptions as $field => $label)
                <option value="{{ $field }}" @selected($currentSort === $field)>Sort: {{ $label }}</option>
            @endforeach
        </select>

        <select name="dir" onchange="this.form.submit()"
                class="w-full sm:w-auto px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white font-medium text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
            <option value="desc" @selected($currentDir === 'desc')>Descending</option>
            <option value="asc" @selected($currentDir === 'asc')>Ascending</option>
        </select>

        <select name="per_page" onchange="this.form.submit()"
                class="w-full sm:w-auto px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white font-medium text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
            @foreach([5, 10, 25, 50] as $size)
                <option value="{{ $size }}" @selected($currentPerPage === $size)>Show: {{ $size }}</option>
            @endforeach
        </select>

        <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">
            Search
        </button>

        @if($hasFilters)
            <a href="{{ $action }}" class="col-span-2 sm:col-span-1 text-center px-3.5 py-2 rounded-xl border border-orange-200 bg-orange-50 text-orange-700 hover:bg-orange-100 text-sm font-semibold transition">
                Reset
            </a>
        @endif
    </div>
</form>
