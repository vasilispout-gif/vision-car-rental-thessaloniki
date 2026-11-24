@if($paginator->hasPages())
<nav class="pager" aria-label="Σελίδες">
  <span>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} από {{ $paginator->total() }}</span>
  <span class="actions">
    @if($paginator->onFirstPage())<span class="btn btn-ghost btn-sm" aria-disabled="true" style="opacity:.4">← Προηγούμενη</span>
    @else<a class="btn btn-ghost btn-sm" href="{{ $paginator->previousPageUrl() }}">← Προηγούμενη</a>@endif
    @if($paginator->hasMorePages())<a class="btn btn-ghost btn-sm" href="{{ $paginator->nextPageUrl() }}">Επόμενη →</a>
    @else<span class="btn btn-ghost btn-sm" aria-disabled="true" style="opacity:.4">Επόμενη →</span>@endif
  </span>
</nav>
@endif
