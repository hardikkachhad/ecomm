@if($paginator->total() > 0)
    <div class="bg-white rounded-2xl border border-slate-200 px-5 py-3.5 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm">
        <div class="text-slate-500">
            Showing
            <span class="font-bold text-slate-900">{{ $paginator->firstItem() }}</span>
            to
            <span class="font-bold text-slate-900">{{ $paginator->lastItem() }}</span>
            of
            <span class="font-bold text-slate-900">{{ $paginator->total() }}</span>
            results
        </div>

        <nav class="flex flex-wrap items-center gap-1.5" aria-label="Pagination">
            @if($paginator->onFirstPage())
                <span class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-400 font-semibold text-xs cursor-not-allowed">
                    &laquo; Prev
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-orange-50 hover:text-orange-600 hover:border-orange-200 font-semibold text-xs transition">
                    &laquo; Prev
                </a>
            @endif

            @php
                $lastPage = $paginator->lastPage();
                $currentPage = $paginator->currentPage();
                $startPage = max(1, $currentPage - 2);
                $endPage = min($lastPage, $currentPage + 2);
            @endphp

            @if($startPage > 1)
                <a href="{{ $paginator->url(1) }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-orange-50 hover:text-orange-600 text-xs font-semibold">1</a>
                @if($startPage > 2)
                    <span class="px-1.5 text-slate-400 text-xs">...</span>
                @endif
            @endif

            @for($page = $startPage; $page <= $endPage; $page++)
                @if($page === $currentPage)
                    <span class="px-3 py-1.5 rounded-xl bg-blue-600 text-white font-bold text-xs shadow-sm">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $paginator->url($page) }}"
                       class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-orange-50 hover:text-orange-600 hover:border-orange-200 font-semibold text-xs transition">
                        {{ $page }}
                    </a>
                @endif
            @endfor

            @if($endPage < $lastPage)
                @if($endPage < $lastPage - 1)
                    <span class="px-1.5 text-slate-400 text-xs">...</span>
                @endif
                <a href="{{ $paginator->url($lastPage) }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-orange-50 hover:text-orange-600 text-xs font-semibold">{{ $lastPage }}</a>
            @endif

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-orange-50 hover:text-orange-600 hover:border-orange-200 font-semibold text-xs transition">
                    Next &raquo;
                </a>
            @else
                <span class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-400 font-semibold text-xs cursor-not-allowed">
                    Next &raquo;
                </span>
            @endif
        </nav>
    </div>
@endif
