{{--
    Port of InvoicePlane v1.7.3 application/modules/tax_rates/views/form.php
    Shared by the create and edit pages (v1 used one form view for both).

    $submit: Livewire method that persists the form ("create" / "save").
    Every input is the resource's own Filament form field (TaxRateForm). v1 fields: name, percent.
    v2-only fields (code, type, active) follow them. Labels sit left of the inputs like v1's
    ".form-horizontal" (the page classes switch the schema to inline labels).
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit" class="form-horizontal">

        <x-core::legacy.headerbar :title="trans('ip.tax_rate_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" sm="8">
                    <x-core::legacy.field name="name" />
                    <x-core::legacy.field name="rate" class="has-feedback" />
                    <x-core::legacy.field name="code" />
                    <x-core::legacy.field name="tax_rate_type" />
                    <x-core::legacy.field name="is_active" no-margin />
                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
