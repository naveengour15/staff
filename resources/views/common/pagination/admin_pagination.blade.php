<div class="pagination-wrapper">
    <form method="get" class="per-page-form">
        <label for="per_page">Number of rows:</label>
        <select name="per_page" id="per_page" onchange="this.form.submit()">
            @foreach ([5, 10, 20, 30, 40, 50, 60, 70, 80, 90, 100, 150, 200, 500, 750, 1000] as $size)
                <option value="{{ $size }}" {{ request('per_page', 20) == $size ? 'selected' : '' }}>
                    {{ $size }}
                </option>
            @endforeach
        </select>
        @foreach (request()->except('per_page', 'page') as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
    </form>

    <nav>
        <ul class="pagination">
            {{-- Prev Button --}}
            @if ($pageData->onFirstPage())
                <li class="page-item disabled"><span class="page-link"><i class="ti ti-chevron-left"></i> Prev</span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $pageData->previousPageUrl() }}"><i class="ti ti-chevron-left"></i> Prev</a></li>
            @endif

            @php
                $currentPage = $pageData->currentPage();
                $lastPage = $pageData->lastPage();
                $range = 1;
            @endphp

            {{-- First Page --}}
            @if ($currentPage > $range + 1)
                <li class="page-item"><a class="page-link" href="{{ $pageData->url(1) }}">1</a></li>
                @if ($currentPage > $range + 2)
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif
            @endif

            {{-- Current Pages --}}
            @for ($i = max(1, $currentPage - $range); $i <= min($lastPage, $currentPage + $range); $i++)
                <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $pageData->url($i) }}">{{ $i }}</a>
                </li>
            @endfor

            {{-- Last Page --}}
            @if ($currentPage < $lastPage - $range)
                @if ($currentPage < $lastPage - $range - 1)
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif
                <li class="page-item"><a class="page-link" href="{{ $pageData->url($lastPage) }}">{{ $lastPage }}</a></li>
            @endif

            {{-- Next Button --}}
            @if ($pageData->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $pageData->nextPageUrl() }}">Next <i class="ti ti-chevron-right"></i></a></li>
            @else
                <li class="page-item disabled"><span class="page-link">Next <i class="ti ti-chevron-right"></i></span></li>
            @endif
        </ul>
    </nav>
</div>

<style>
.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}
.per-page-form {
    display: flex;
    align-items: center;
    gap: 8px;
}
.per-page-form label {
    margin: 0;
    font-size: 14px;
    white-space: nowrap;
}
.per-page-form select {
    padding: 6px 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
}
.pagination {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0;
    gap: 4px;
    flex-wrap: wrap;
}
.pagination .page-item .page-link {
    padding: 6px 12px;
    border: 1.5px solid var(--border);
    border-radius: 6px;
    color: #374151;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.2s;
    background: #fff;
    font-size: 14px;
}
.pagination .page-item .page-link:hover {
    background: #f3f4f6;
    border-color: var(--y)
}
.pagination .page-item.active .page-link {
    background: var(--y);
    color: var(--k);
    border-color: var(--y);
}
.pagination .page-item.disabled .page-link {
    color: #9ca3af;
    cursor: not-allowed;
    background: #f9fafb;
}
@media (max-width: 768px) {
    .pagination-wrapper {
        flex-direction: column;
        align-items: start;
    }
    .per-page-form {
        justify-content: space-between;
    }
    .pagination {
        justify-content: center;
    }
}
@media (max-width: 480px) {
    .pagination .page-item .page-link {
        padding: 5px 9px;
        font-size: 13px;
    }
    .per-page-form label {
        font-size: 13px;
    }
}
</style>