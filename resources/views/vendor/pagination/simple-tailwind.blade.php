<div style="display:flex;align-items:center;justify-content:space-between;font-size:12px;color:#6b7280">
  @if($paginator->hasPages())
  <div>Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</div>
  <div style="display:flex;gap:4px">
    @if($paginator->onFirstPage())
      <span style="padding:5px 10px;background:#1e2535;border-radius:6px;color:#4b5563;cursor:not-allowed">←</span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" style="padding:5px 10px;background:#1e2535;border-radius:6px;color:#d1d5db;text-decoration:none">←</a>
    @endif
    @foreach($elements as $element)
      @if(is_string($element))
        <span style="padding:5px 8px;color:#6b7280">...</span>
      @endif
      @if(is_array($element))
        @foreach($element as $page => $url)
          @if($page == $paginator->currentPage())
            <span style="padding:5px 10px;background:#f59e0b;border-radius:6px;color:#000;font-weight:600">{{ $page }}</span>
          @else
            <a href="{{ $url }}" style="padding:5px 10px;background:#1e2535;border-radius:6px;color:#d1d5db;text-decoration:none">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach
    @if($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" style="padding:5px 10px;background:#1e2535;border-radius:6px;color:#d1d5db;text-decoration:none">→</a>
    @else
      <span style="padding:5px 10px;background:#1e2535;border-radius:6px;color:#4b5563;cursor:not-allowed">→</span>
    @endif
  </div>
  @endif
</div>
