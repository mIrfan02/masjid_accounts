{{-- Pagination footer for a table card. Expects: $paginator --}}
@if($paginator->hasPages())
<div class="card-body border-top d-flex flex-wrap gap-2 justify-content-between align-items-center py-2">
    <p class="text-muted small mb-0">Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</p>
    {{ $paginator->withQueryString()->onEachSide(1)->links('pagination::bootstrap-5') }}
</div>
@endif
