{{--
    Port of InvoicePlane v1.7.3 application/modules/units/views/form.php
    (v1 "units" = v2 product units). Shared by the create and edit pages.
    Page classes: Modules\Products\Filament\Company\Resources\ProductUnits\Pages\{CreateProductUnit,EditProductUnit}

    $submit: Livewire method that persists the form ("create" / "save").
    Both inputs are the resource's own Filament fields (ProductUnitForm).
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.add_unit')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="6" class="lg:col-start-4">

                    <x-core::legacy.alerts />

                    <x-core::legacy.field name="unit_name" />
                    <x-core::legacy.field name="unit_name_plrl" />

                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
