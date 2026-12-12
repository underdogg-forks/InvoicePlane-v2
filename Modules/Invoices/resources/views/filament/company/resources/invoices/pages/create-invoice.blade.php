{{--
    Port of InvoicePlane v1.7.3 application/modules/invoices/views/modal_create_invoice.php
    Page class: Modules\Invoices\Filament\Company\Resources\Invoices\Pages\CreateInvoice

    v1 created an invoice from a modal (Client, Invoice Date, Invoice Password, Invoice Group) and
    then opened the invoice screen, where the items are added. This page keeps that flow: the
    v1 fields first and in v1's order, then the fields v2 additionally requires to create an
    invoice (status, number, due date) and its optional references; saving redirects to the
    invoice screen (EditInvoice = v1 invoices/view). No items here — v2's create schema does not
    require any.
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form submit="create">

        <x-core::legacy.headerbar :title="trans('ip.create_invoice')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">
                    <x-core::legacy.panel id="create-invoice" :heading="trans('ip.create_invoice')">
                        <x-core::legacy.field name="customer_id" />
                        <x-core::legacy.field name="invoiced_at" />
                        <x-core::legacy.field name="invoice_password" />
                        <x-core::legacy.field name="numbering_id" />

                        <x-core::legacy.row>
                            <x-core::legacy.col xs="12" sm="6">
                                <x-core::legacy.field name="invoice_status" />
                            </x-core::legacy.col>
                            <x-core::legacy.col xs="12" sm="6">
                                <x-core::legacy.field name="invoice_number" />
                            </x-core::legacy.col>
                            <x-core::legacy.col xs="12" sm="6">
                                <x-core::legacy.field name="invoice_due_at" />
                            </x-core::legacy.col>
                            <x-core::legacy.col xs="12" sm="6">
                                <x-core::legacy.field name="client_reference" />
                            </x-core::legacy.col>
                            <x-core::legacy.col xs="12" sm="6">
                                <x-core::legacy.field name="work_order" no-margin />
                            </x-core::legacy.col>
                        </x-core::legacy.row>
                    </x-core::legacy.panel>
                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
