{{--
    Port of InvoicePlane v1.7.3 application/modules/quotes/views/modal_create_quote.php
    Page class: Modules\Quotes\Filament\Company\Resources\Quotes\Pages\CreateQuote

    v1 created a quote from a modal (client, quote date, quote password, invoice group) and then
    landed on the quote screen. v2 creates through a page, so the modal's body is this page's
    panel, with the modal's Submit / Cancel pair in the headerbar; after Submit the user lands on
    the quote screen (EditQuote = v1 quotes/view) where items, totals and notes are edited.

    Field mapping: client_id -> prospect_id, quote_date_created -> quoted_at,
    quote_password -> quote_password, invoice_group_id -> numbering_id.
    v2-only fields the create schema needs or offers (quote number, status, expiry date, client
    reference, work order) follow the v1 fields in the same panel.
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form submit="create">

        <x-core::legacy.headerbar :title="trans('ip.create_quote')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" :submit-label="trans('ip.submit')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">
                    <x-core::legacy.panel id="create-quote" :heading="trans('ip.create_quote')">
                        <x-core::legacy.field name="prospect_id" />
                        <x-core::legacy.field name="quoted_at" />
                        <x-core::legacy.field name="quote_password" />
                        <x-core::legacy.field name="numbering_id" />

                        <x-core::legacy.row>
                            <x-core::legacy.col xs="12" sm="6">
                                <x-core::legacy.field name="quote_number" />
                            </x-core::legacy.col>
                            <x-core::legacy.col xs="12" sm="6">
                                <x-core::legacy.field name="quote_status" />
                            </x-core::legacy.col>
                            <x-core::legacy.col xs="12" sm="6">
                                <x-core::legacy.field name="quote_expires_at" />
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
