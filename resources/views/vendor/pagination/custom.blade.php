@if ($paginator->hasPages())
<nav style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
  {{-- Results Count --}}
  <div style="font-size:12px;color:var(--muted);">
    Showing <strong style="color:var(--text);">{{ $paginator->firstItem() ?? 0 }}</strong> to <strong style="color:var(--text);">{{ $paginator->lastItem() ?? 0 }}</strong> of <strong style="color:var(--text);">{{ $paginator->total() }}</strong> results
  </div>

  {{-- Pagination Links --}}
  <div style="display:flex;align-items:center;gap:6px;">
    {{-- Previous Button --}}
    @if ($paginator->onFirstPage())
      <span style="display:inline-flex;align-items:center;gap:4px;padding:7px 12px;border-radius:7px;font-size:12px;font-weight:600;background:var(--g1);color:var(--muted);cursor:not-allowed;border:1.5px solid var(--border);">
        ← Prev
      </span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" style="display:inline-flex;align-items:center;gap:4px;padding:7px 12px;border-radius:7px;font-size:12px;font-weight:600;background:white;color:var(--text);cursor:pointer;border:1.5px solid var(--border);text-decoration:none;transition:all 0.15s;"
         onmouseover="this.style.background='var(--k)';this.style.color='var(--w)';this.style.borderColor='var(--k)';"
         onmouseout="this.style.background='white';this.style.color='var(--text)';this.style.borderColor='var(--border)';">
        ← Prev
      </a>
    @endif

    {{-- Page Numbers --}}
    @foreach ($elements as $element)
      @if (is_string($element))
        <span style="display:inline-flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 8px;border-radius:7px;font-size:12px;font-weight:600;background:var(--g1);color:var(--muted);border:1.5px solid var(--border);">
          {{ $element }}
        </span>
      @endif

      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span style="display:inline-flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 8px;border-radius:7px;font-size:12px;font-weight:700;background:var(--y);color:var(--k);border:1.5px solid var(--y);cursor:default;">
              {{ $page }}
            </span>
          @else
            <a href="{{ $url }}" style="display:inline-flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 8px;border-radius:7px;font-size:12px;font-weight:600;background:white;color:var(--text);border:1.5px solid var(--border);text-decoration:none;transition:all 0.15s;"
               onmouseover="this.style.background='var(--g1)';this.style.borderColor='var(--y)';"
               onmouseout="this.style.background='white';this.style.borderColor='var(--border)';">
              {{ $page }}
            </a>
          @endif
        @endforeach
      @endif
    @endforeach

    {{-- Next Button --}}
    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" style="display:inline-flex;align-items:center;gap:4px;padding:7px 12px;border-radius:7px;font-size:12px;font-weight:600;background:white;color:var(--text);cursor:pointer;border:1.5px solid var(--border-01);text-decoration:none;transition:all 0.15s;"
         onmouseover="this.style.background='var(--k)';this.style.color='var(--w)';this.style.borderColor='var(--k)';"
         onmouseout="this.style.background='white';this.style.color='var(--text)';this.style.borderColor='var(--border)';">
        Next →
      </a>
    @else
      <span style="display:inline-flex;align-items:center;gap:4px;padding:7px 12px;border-radius:7px;font-size:12px;font-weight:600;background:var(--g1);color:var(--muted);cursor:not-allowed;border:1.5px solid var(--border-01);">
        Next →
      </span>
    @endif
  </div>
</nav>
@endif
