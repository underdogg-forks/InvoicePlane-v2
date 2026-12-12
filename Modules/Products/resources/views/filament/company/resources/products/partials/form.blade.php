{{--
    Port of InvoicePlane v1.7.3 application/modules/products/views/form.php
    Shared by the create and edit pages (v1 used one form view for both).
    Page classes: Modules\Products\Filament\Company\Resources\Products\Pages\{CreateProduct,EditProduct}

    $submit: Livewire method that persists the form ("create" / "save").

    Every input is the resource's own Filament form field (ProductForm), placed into the v1 panels:
    v1 family_id → category_id, product_sku → code, product_price → price, purchase_price → cost_price.
    v2-only: product type (required), directly below the product name.
    Not shown: v1 provider_name (no v2 column) and the SUMEX panel with product_tariff (v1 only
    rendered it when the SUMEX setting was on; v2 has no SUMEX setting).
--}}
@php
    $resource = static::getResource();
    $product = $this->record ?? null;
@endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.products_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="6">

                    <x-core::legacy.panel>
                        <x-slot:heading>
                            @if ($product?->exists)
                                #{{ $product->getKey() }}&nbsp;{{ $product->product_name }}
                            @else
                                {{ trans('ip.new_product') }}
                            @endif
                        </x-slot:heading>

                        <x-core::legacy.field name="category_id" />
                        <x-core::legacy.field name="code" />
                        <x-core::legacy.field name="product_name" />
                        <x-core::legacy.field name="type" />
                        <x-core::legacy.field name="description" />
                        <x-core::legacy.field name="price" />
                        <x-core::legacy.field name="unit_id" />
                        <x-core::legacy.field name="tax_rate_id" no-margin />
                    </x-core::legacy.panel>

                </x-core::legacy.col>

                <x-core::legacy.col xs="12" md="6">

                    <x-core::legacy.panel :heading="trans('ip.extra_information')">
                        <x-core::legacy.field name="cost_price" no-margin />
                    </x-core::legacy.panel>

                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
