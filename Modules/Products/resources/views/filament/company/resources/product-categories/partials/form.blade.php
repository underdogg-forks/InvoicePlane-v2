{{--
    Port of InvoicePlane v1.7.3 application/modules/families/views/form.php
    (v1 "families" = v2 product categories). Shared by the create and edit pages.
    Page classes: Modules\Products\Filament\Company\Resources\ProductCategories\Pages\{CreateProductCategory,EditProductCategory}

    $submit: Livewire method that persists the form ("create" / "save").
    v1 family_name → category_name (the resource's own Filament field, ProductCategoryForm).
--}}
@php
    $resource = static::getResource();
    $isUpdate = $submit === 'save';
@endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans($isUpdate ? 'ip.family' : 'ip.add_family')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="6" class="lg:col-start-4">

                    <x-core::legacy.alerts />

                    <x-core::legacy.field name="category_name" />

                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
