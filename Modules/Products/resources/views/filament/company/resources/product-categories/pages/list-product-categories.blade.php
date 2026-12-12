{{--
    Port of InvoicePlane v1.7.3 application/modules/families/views/index.php
    Page class: Modules\Products\Filament\Company\Resources\ProductCategories\Pages\ListProductCategories
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.families')">

        <x-core::legacy.headerbar-item>
            @if ($resource::canCreate())
                <x-core::legacy.btn variant="primary" size="sm" icon="plus" :href="$resource::getUrl('create')">
                    {{ trans('ip.new') }}
                </x-core::legacy.btn>
            @endif
        </x-core::legacy.headerbar-item>

        <x-core::legacy.headerbar-item>
            <x-core::legacy.pager />
        </x-core::legacy.headerbar-item>

    </x-core::legacy.headerbar>

    <x-core::legacy.content table>

        <x-core::legacy.alerts />

        <div id="filter_results">
            @include('products::filament.company.resources.product-categories.partials.families-table', ['records' => $this->getTableRecords(), 'embedded' => false])
        </div>

    </x-core::legacy.content>
</x-core::legacy.page>
