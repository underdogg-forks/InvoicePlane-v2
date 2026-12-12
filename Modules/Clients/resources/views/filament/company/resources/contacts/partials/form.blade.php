{{--
    v2-only resource (v1 kept contact data inside the client form) in the v1 form layout, modelled on
    the "Personal information" and "Contact information" panels of InvoicePlane v1.7.3
    application/modules/clients/views/form.php
    Page classes: …\Contacts\Pages\{CreateContact,EditContact}

    $submit: Livewire method that persists the form ("create" / "save").
    The inputs are the resource's own Filament form fields (ContactForm) placed into the v1 panels:
    - Personal information: client (relation_id, v2-only), first / last name (v1 client_name /
      client_surname), gender (v1 client_gender).
    - Contact information: the contact's primary email and phone. In v2 these live in the
      communications table and the form shows them read-only (ContactForm placeholders); v1's
      fax / mobile / web inputs have no v2 column and are not shown.
    The schema's "client information" summary fieldset repeats the selected client and is not ported.
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.contact_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" sm="6"><!-- personal -->
                    <x-core::legacy.panel :heading="trans('ip.personal_information')">
                        <x-core::legacy.field name="relation_id" />
                        <x-core::legacy.field name="first_name" />
                        <x-core::legacy.field name="last_name" />
                        <x-core::legacy.field name="gender" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>

                <x-core::legacy.col xs="12" sm="6"><!-- Contact -->
                    <x-core::legacy.panel :heading="trans('ip.contact_information')">
                        <x-core::legacy.field name="primary_email" />
                        <x-core::legacy.field name="primary_phone" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
