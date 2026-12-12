{{--
    v2-only resource in the v1 form pattern (InvoicePlane v1.7.3
    application/modules/tax_rates/views/form.php): headerbar with Save / Cancel, ".form-horizontal" body.
    Shared by the create and edit pages.

    $submit: Livewire method that persists the form ("create" / "save").
    Every input is the resource's own Filament form field (CompanyForm).
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit" class="form-horizontal">

        <x-core::legacy.headerbar :title="trans('ip.company_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" sm="8">
                    <x-core::legacy.field name="name" />
                    <x-core::legacy.field name="slug" />
                    <x-core::legacy.field name="search_code" />
                    <x-core::legacy.field name="vat_number" />
                    <x-core::legacy.field name="id_number" />
                    <x-core::legacy.field name="coc_number" no-margin />
                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
