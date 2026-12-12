{{--
    Port of InvoicePlane v1.7.3 application/modules/clients/views/form.php
    Shared by the create and edit pages (v1 used one form view for both).

    $submit: Livewire method that persists the form ("create" / "save").
    Every input is the resource's own Filament form field (RelationForm), placed into the
    v1 panels. v1 fields that have no v2 column (address, gender, birthdate, SUMEX, …) are
    not shown; v2-only fields (relation number, type, CoC, …) sit in the closest v1 panel.
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.client_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" sm="6"><!-- personal -->
                    <x-core::legacy.panel>
                        <x-slot:heading>
                            {{ trans('ip.personal_information') }}
                        </x-slot:heading>

                        <x-core::legacy.field name="company_name" />
                        <x-core::legacy.field name="trading_name" />
                        <x-core::legacy.field name="unique_name" />
                        <x-core::legacy.field name="relation_number" />
                        <x-core::legacy.field name="relation_type" />
                        <x-core::legacy.field name="relation_status" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>

                <x-core::legacy.col xs="12" sm="6"><!-- Contact -->
                    <x-core::legacy.panel :heading="trans('ip.contact_information')">
                        <x-core::legacy.field name="primary_contact_id" />
                        <x-core::legacy.field name="email" />
                        <x-core::legacy.field name="email_cc" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>

                <x-core::legacy.col xs="12" sm="6"><!-- Tax -->
                    <x-core::legacy.panel :heading="trans('ip.tax_information')">
                        <x-core::legacy.field name="vat_number" />
                        <x-core::legacy.field name="coc_number" />
                        <x-core::legacy.field name="id_number" />
                        <x-core::legacy.field name="registered_at" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
