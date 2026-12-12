{{--
    Port of InvoicePlane v1.7.3 application/modules/payments/views/form.php
    Shared by the create and edit pages (v1 used one form view for both).
    Page classes: Modules\Payments\Filament\Company\Resources\Payments\Pages\{CreatePayment,EditPayment}

    $submit: Livewire method that persists the form ("create" / "save").

    v1 ".form-horizontal": label (2 columns, right aligned) beside the control (6 columns) — the
    pages switch the Filament fields to inline labels (hasInlineLabels()), the 8-column wrapper
    below gives the v1 widths. Every input is the resource's own Filament form field (PaymentForm).
    v2-only fields: payment status (required) directly below the payment method, and the payment
    number at the end. v1 payment custom fields are not rendered: the v2 PaymentForm
    schema has none. The schema's "customer" placeholder is not rendered: as in v1 the client
    is part of the invoice option label.
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit" class="form-horizontal">

        <x-core::legacy.headerbar :title="trans('ip.payment_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" sm="8" class="md:[&_.fi-fo-field-label-ctn]:justify-end md:[&_.fi-fo-field-label]:justify-end">
                    <x-core::legacy.field name="invoice_id" />
                    <x-core::legacy.field name="paid_at" />
                    <x-core::legacy.field name="payment_amount" />
                    <x-core::legacy.field name="payment_method" class="payment-method-wrapper" />
                    <x-core::legacy.field name="payment_status" />
                    <x-core::legacy.field name="note" />
                    <x-core::legacy.field name="payment_number" />
                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
