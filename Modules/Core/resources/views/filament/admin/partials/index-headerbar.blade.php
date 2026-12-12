{{--
    Shared "#headerbar" of the admin index pages — the block every v1 index view repeats
    (InvoicePlane v1.7.3 e.g. application/modules/tax_rates/views/index.php): title, "New"
    link to the create page, pager().
    $title: headerbar title. Rendered inside a ListRecords page ($this).
--}}
@php
    $resource = static::getResource();
    $paginator = $this->getTableRecords();
    $total = method_exists($paginator, 'total') ? $paginator->total() : count($paginator);
@endphp
<x-core::legacy.headerbar :title="$title">

    <x-core::legacy.headerbar-item>
        @if ($resource::hasPage('create') && $resource::canCreate())
            <x-core::legacy.btn variant="primary" size="sm" icon="plus" :href="$resource::getUrl('create')"
                                aria-label="{{ trans('ip.new') }} {{ $resource::getModelLabel() }}">
                {{ trans('ip.new') }}
            </x-core::legacy.btn>
        @endif
    </x-core::legacy.headerbar-item>

    <x-core::legacy.headerbar-item>
        <x-core::legacy.pager />
        {{-- v1 had no record count; kept for screen readers (Filament's own pagination overview text). --}}
        <span class="sr-only" role="status">{{ trans_choice('filament::components/pagination.overview', $total, ['first' => method_exists($paginator, 'firstItem') ? (int) $paginator->firstItem() : 1, 'last' => method_exists($paginator, 'lastItem') ? (int) $paginator->lastItem() : $total, 'total' => $total]) }}</span>
    </x-core::legacy.headerbar-item>

</x-core::legacy.headerbar>
