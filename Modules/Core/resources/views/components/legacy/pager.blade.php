{{--
    v1 pager() helper: first / previous / next / last buttons.
    Drives the page's Filament table paginator (ListRecords), so sorting, search and
    filters keep applying.
--}}
@php
    $paginator = $this->getTableRecords();
    $isPaginator = $paginator instanceof \Illuminate\Contracts\Pagination\Paginator;
    $current = $isPaginator ? $paginator->currentPage() : 1;
    $last = ($paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator) ? $paginator->lastPage() : null;
    $hasMore = $isPaginator && $paginator->hasMorePages();
    $pageName = $this->getTablePaginationPageName();
    $total = ($paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator) ? $paginator->total() : $paginator->count();
@endphp
{{-- Screen-reader total ("N results"), also what the E2E list assertions cross-check rows against. --}}
<span class="pager-total sr-only" role="status">{{ $total }} {{ \Illuminate\Support\Str::plural('result', $total) }}</span>
<x-core::legacy.btn-group class="btn-group-sm pager-buttons">
    <x-core::legacy.btn size="sm" icon="fast-backward" title="{{ trans('ip.first') }}" :disabled="$current <= 1"
                        wire:click="gotoPage(1, '{{ $pageName }}')" class="pager-first" />
    <x-core::legacy.btn size="sm" icon="backward" title="{{ trans('ip.prev') }}" :disabled="$current <= 1"
                        wire:click="previousPage('{{ $pageName }}')" class="pager-prev" />
    <x-core::legacy.btn size="sm" icon="forward" title="{{ trans('ip.next') }}" :disabled="! $hasMore"
                        wire:click="nextPage('{{ $pageName }}')" class="pager-next" />
    @if ($last)
        <x-core::legacy.btn size="sm" icon="fast-forward" title="{{ trans('ip.last') }}" :disabled="! $hasMore"
                            wire:click="gotoPage({{ $last }}, '{{ $pageName }}')" class="pager-last" />
    @endif
</x-core::legacy.btn-group>
