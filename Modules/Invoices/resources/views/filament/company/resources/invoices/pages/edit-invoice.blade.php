{{--
    Port of InvoicePlane v1.7.3 application/modules/invoices/views/view.php
    (+ partial_itemlist_table.php, partial_itemlist_table_invoice_discount.php and
    layout/partial/itemlist_table_item_discount_{input,show}.php for the item table)
    Page class: Modules\Invoices\Filament\Company\Resources\Invoices\Pages\EditInvoice

    Every input is a field of the resource's own Filament form (InvoiceForm), placed in v1's
    positions; the item table is the form's real `invoiceItems` repeater. The headerbar
    "Options" entries mount the page's Filament actions (v1 modal_*.php rebuilt as action modals).

    v1 -> v2 notes:
    - v1 fields without a v2 column are not shown: payment method, guest URL (v2 has no public
      invoice page), custom fields, e-invoice marker, "change user", invoice tax (legacy calculation).
    - v2-only fields sit in the v1 details box: numbering, client reference, work order, last
      reminder sent. v2's "notes" field gets its own panel next to the v1 terms panel.
    - v1 changed the client through a modal (pencil next to the name); here the pencil reveals
      the form's own client select.
    - v1's two item-table layouts (table / responsive, a v1 setting) are one responsive layout here.
    - v1 "Add task" is not offered: v2's invoice service does not bill tasks.
    - Totals show the saved values and refresh on Save, exactly like v1.
--}}
@php
    use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
    use Modules\Core\Enums\Permission;
    use Modules\Core\Support\LegacyFormat;
    use Modules\Invoices\Enums\InvoiceStatus;
    use Modules\Invoices\Filament\Company\Actions\EnterPaymentAction;
    use Modules\Invoices\Filament\Company\Actions\SendReminderAction;
    use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;

    /** @var \Modules\Invoices\Models\Invoice $invoice */
    $invoice = $this->getRecord();
    $user = auth()->user();
    $client = $invoice->customer;
    $address = $client?->primaryAddress ?? $client?->addresses()->first();
    $currency = $client?->currency_code;
    $isCredit = (string) $invoice->invoice_sign === '-1';
    $canSave = ! $invoice->is_read_only || $invoice->invoice_status !== InvoiceStatus::PAID;
    $canEmail = $user?->can(Permission::EMAIL_INVOICES->value) ?? false;
    $paid = InvoiceResource::legacyPaid($invoice);
    $balance = InvoiceResource::legacyBalance($invoice);
    $itemsKey = $this->form->getComponentByStatePath('invoiceItems')?->getKey();
@endphp
<x-core::legacy.page>
    <x-core::legacy.form submit="save">

        <x-core::legacy.headerbar>
            <x-slot:heading>
                {{ trans('ip.invoice') }} {{ $invoice->invoice_number ? '#' . $invoice->invoice_number : trans('ip.id') . ': ' . $invoice->getKey() }}
            </x-slot:heading>

            <x-core::legacy.headerbar-item>
                <x-core::legacy.btn-group class="btn-group-sm">
                    <x-core::legacy.options icon="caret-down" :label="trans('ip.options')">
                        @if (in_array($invoice->invoice_status, [InvoiceStatus::SENT, InvoiceStatus::PAID, InvoiceStatus::PARTIALLY_PAID], true))
                            <x-core::legacy.options-item icon="minus" id="btn_create_credit" data-invoice-id="{{ $invoice->getKey() }}"
                                                         wire:click="mountAction('create_credit_note')">
                                {{ trans('ip.create_credit_invoice') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if ($user?->can(Permission::CREATE_PAYMENTS->value) && EnterPaymentAction::isPayable($invoice))
                            <x-core::legacy.options-item icon="credit-card" class="invoice-add-payment" data-invoice-id="{{ $invoice->getKey() }}"
                                                         wire:click="mountAction('enter_payment')">
                                {{ trans('ip.enter_payment') }}
                            </x-core::legacy.options-item>
                        @endif
                        <x-core::legacy.options-item icon="print" id="btn_generate_pdf" data-invoice-id="{{ $invoice->getKey() }}"
                                                     wire:click="mountAction('download_pdf')">
                            {{ trans('ip.download_pdf') }}
                        </x-core::legacy.options-item>
                        <x-core::legacy.options-item icon="eye" id="btn_preview" wire:click="mountAction('preview')">
                            {{ trans('ip.preview') }}
                        </x-core::legacy.options-item>
                        @if ($canEmail)
                            <x-core::legacy.options-item icon="send" id="btn_send_email" wire:click="mountAction('email_invoice')">
                                {{ trans('ip.send_email') }}
                            </x-core::legacy.options-item>
                            @if (SendReminderAction::isOverdue($invoice))
                                <x-core::legacy.options-item icon="bell" id="btn_send_reminder" wire:click="mountAction('send_reminder')">
                                    {{ trans('ip.send_reminder') }}
                                </x-core::legacy.options-item>
                            @endif
                        @endif
                        <x-core::legacy.options-item divider />
                        <x-core::legacy.options-item icon="refresh" id="btn_create_recurring" data-invoice-id="{{ $invoice->getKey() }}"
                                                     wire:click="mountAction('create_recurring')">
                            {{ trans('ip.create_recurring') }}
                        </x-core::legacy.options-item>
                        <x-core::legacy.options-item icon="copy" id="btn_copy_invoice" data-invoice-id="{{ $invoice->getKey() }}"
                                                     wire:click="mountAction('copy_invoice')">
                            {{ trans('ip.copy_invoice') }}
                        </x-core::legacy.options-item>
                        @if (InvoiceResource::canDelete($invoice) && $invoice->invoice_status !== InvoiceStatus::PAID && ! $invoice->is_read_only)
                            <x-core::legacy.options-item icon="trash-o" id="btn_delete_invoice" wire:click="mountAction('delete')">
                                {{ trans('ip.delete') }}
                            </x-core::legacy.options-item>
                        @endif
                    </x-core::legacy.options>

                    @if ($canSave)
                        <x-core::legacy.btn id="btn_save_invoice" type="submit" variant="success" size="sm" icon="check"
                                            wire:loading.attr="disabled">
                            {{ trans('ip.save') }}
                        </x-core::legacy.btn>
                    @endif
                </x-core::legacy.btn-group>
            </x-core::legacy.headerbar-item>

            <x-core::legacy.headerbar-item class="invoice-labels">
                @if ($isCredit)
                    <x-core::legacy.label status="warning"><x-core::legacy.icon name="minus" size="w-[10px] h-[10px]" /> {{ trans('ip.credit_invoice') }}</x-core::legacy.label>
                @endif
                @if ($invoice->is_read_only)
                    <x-core::legacy.label status="danger"><x-core::legacy.icon name="read-only" size="w-[10px] h-[10px]" /> {{ trans('ip.read_only') }}</x-core::legacy.label>
                @endif
            </x-core::legacy.headerbar-item>
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <div id="invoice_form">
                <div class="invoice">

                    <x-core::legacy.row>
                        <x-core::legacy.col xs="12" sm="6" md="5">
                            <div x-data="{ changeClient: @js($errors->has('data.customer_id')) }">
                                <h2 class="mb-[10px] mt-[20px] text-[30px] font-medium leading-[1.1]">
                                    @if ($client)
                                        <a class="text-[#2C8EDD] hover:underline" href="{{ RelationResource::getUrl('view', ['record' => $client]) }}">{{ $client->company_name }}</a>
                                    @endif
                                    <button type="button" id="invoice_change_client" class="small cursor-pointer align-middle text-[#333]"
                                            title="{{ trans('ip.change_client') }}" x-on:click="changeClient = ! changeClient">
                                        <x-core::legacy.icon name="edit" size="w-[18px] h-[18px]" />
                                    </button>
                                </h2>
                                <div x-show="changeClient" x-cloak class="mt-[10px]">
                                    <x-core::legacy.field name="customer_id" />
                                </div>
                            </div>
                            <br>
                            <div class="client-address">
                                {{-- v1 clients/partial_client_address.php --}}
                                @if ($address)
                                    @if ($address->address_1)<span class="client-address-street-line">{{ trim($address->address_1 . ' ' . $address->number) }}<br></span>@endif
                                    @if ($address->address_2)<span class="client-address-street-line">{{ $address->address_2 }}<br></span>@endif
                                    <span class="client-adress-town-line">{{ trim(collect([$address->city, $address->state_or_province, $address->postal_code])->filter()->implode(' ')) }}</span>
                                    @if ($address->country)<br><span class="client-adress-country-line">{{ $address->country }}</span>@endif
                                @endif
                            </div>
                            @if ($client?->email)
                                <hr class="my-[20px] border-t border-[#eee]">
                                <div>{{ trans('ip.email') }}:&nbsp;<a class="text-[#2C8EDD] hover:underline" href="mailto:{{ $client->email }}">{{ $client->email }}</a></div>
                            @endif
                        </x-core::legacy.col>

                        <x-core::legacy.col xs="12" sm="6" md="6" class="lg:col-start-7">
                            <x-core::legacy.panel class="details-box">
                                <x-core::legacy.row>
                                    @if ($isCredit && $invoice->creditInvoiceParent)
                                        <x-core::legacy.col xs="12">
                                            <x-core::legacy.alert type="warning" class="small text-[12px]">
                                                <x-core::legacy.icon name="minus" />&nbsp;<a class="underline" href="{{ InvoiceResource::getUrl('edit', ['record' => $invoice->creditInvoiceParent]) }}">{{ trans('ip.credit_invoice_for_invoice') }} {{ $invoice->creditInvoiceParent->invoice_number }}</a>
                                            </x-core::legacy.alert>
                                        </x-core::legacy.col>
                                    @endif

                                    <x-core::legacy.col xs="12" md="6">
                                        <x-core::legacy.field name="invoice_number" class="invoice-properties" />
                                        <x-core::legacy.field name="invoiced_at" class="invoice-properties" />
                                        <x-core::legacy.field name="invoice_due_at" class="invoice-properties" />
                                        <x-core::legacy.field name="numbering_id" class="invoice-properties" />
                                    </x-core::legacy.col>

                                    <x-core::legacy.col xs="12" md="6">
                                        <x-core::legacy.field name="invoice_status" class="invoice-properties" />
                                        <x-core::legacy.field name="invoice_password" class="invoice-properties" />
                                        <x-core::legacy.field name="client_reference" class="invoice-properties" />
                                        <x-core::legacy.field name="work_order" class="invoice-properties" />
                                    </x-core::legacy.col>

                                    <x-core::legacy.col xs="12">
                                        <x-core::legacy.field name="last_reminder_sent" no-margin />
                                    </x-core::legacy.col>
                                </x-core::legacy.row>
                            </x-core::legacy.panel>
                        </x-core::legacy.col>
                    </x-core::legacy.row>

                    <br>

                    {{-- v1 invoices/partial_itemlist_table.php --}}
                    <div id="item_table" class="items">
                        <x-core::legacy.field name="invoiceItems" no-margin />
                    </div>

                    <br>

                    <x-core::legacy.row>
                        <x-core::legacy.col xs="12" md="4">
                            @unless ($invoice->is_read_only)
                                <x-core::legacy.btn-group>
                                    <x-core::legacy.btn size="sm" icon="plus" class="btn_add_row"
                                                        wire:click="mountAction('add', {}, { schemaComponent: '{{ $itemsKey }}' })">
                                        {{ trans('ip.add_new_row') }}
                                    </x-core::legacy.btn>
                                    <x-core::legacy.btn size="sm" icon="database" class="btn_add_product" wire:click="mountAction('add_product')">
                                        {{ trans('ip.add_product') }}
                                    </x-core::legacy.btn>
                                </x-core::legacy.btn-group>
                            @endunless
                        </x-core::legacy.col>

                        <x-core::legacy.col xs="12" md="6" lg="4" class="mt-[15px] lg:col-start-7 lg:mt-0 xl:col-start-9">
                            <x-core::legacy.table bordered :responsive="false" class="invoice-totals text-right">
                                <tr>
                                    <td class="w-[40%]">{{ trans('ip.subtotal') }}</td>
                                    <td class="amount w-[60%]">{{ LegacyFormat::currency($invoice->invoice_item_subtotal, $currency) }}</td>
                                </tr>
                                <tr>
                                    <td>{{ trans('ip.item_tax') }}</td>
                                    <td class="amount">{{ LegacyFormat::currency($invoice->item_tax_total, $currency) }}</td>
                                </tr>
                                {{-- v1 invoices/partial_itemlist_table_invoice_discount.php --}}
                                <tr>
                                    <td class="td-vert-middle">{{ trans('ip.global_discount') }}</td>
                                    <td class="clearfix">
                                        <div class="flex justify-end gap-[5px]">
                                            <x-core::legacy.field name="invoice_discount_amount" no-margin class="discount-field w-1/2" />
                                            <x-core::legacy.field name="invoice_discount_percent" no-margin class="discount-field w-1/2" />
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ trans('ip.total') }}</td>
                                    <td class="amount"><b>{{ LegacyFormat::currency($invoice->invoice_total, $currency) }}</b></td>
                                </tr>
                                <tr>
                                    <td>{{ trans('ip.paid') }}</td>
                                    <td class="amount"><b>{{ LegacyFormat::currency($paid, $currency) }}</b></td>
                                </tr>
                                <tr>
                                    <td><b>{{ trans('ip.balance') }}</b></td>
                                    <td class="amount"><b>{{ LegacyFormat::currency($balance, $currency) }}</b></td>
                                </tr>
                            </x-core::legacy.table>
                        </x-core::legacy.col>
                    </x-core::legacy.row>

                    <hr class="my-[20px] border-t border-[#eee]">

                    <x-core::legacy.row>
                        <x-core::legacy.col xs="12" md="6">
                            <x-core::legacy.panel :heading="trans('ip.invoice_terms')">
                                <x-core::legacy.field name="invoice_terms" no-margin />
                            </x-core::legacy.panel>

                            <x-core::legacy.panel :heading="trans('ip.notes')" no-margin>
                                <x-core::legacy.field name="notes" no-margin />
                            </x-core::legacy.panel>
                        </x-core::legacy.col>

                        <x-core::legacy.col xs="12" md="6" class="mt-[20px] lg:mt-0">
                            {{-- v1 _dropzone_html() --}}
                            <x-core::legacy.panel :heading="trans('ip.attachments')" no-margin>
                                <x-core::legacy.field name="attachments" no-margin />
                            </x-core::legacy.panel>
                        </x-core::legacy.col>
                    </x-core::legacy.row>

                </div>
            </div>
        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
