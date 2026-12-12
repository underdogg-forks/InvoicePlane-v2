{{--
    Port of InvoicePlane v1.7.3 application/modules/invoices/views/partial_invoice_table.php
    Used by: ListInvoices (list-invoices.blade.php) and, embedded, by other v1 pages that show
    invoices (client view "Invoices" tab, dashboard).

    $records:  iterable<Modules\Invoices\Models\Invoice>
    $embedded: true when rendered outside the invoice list page — then only links are used
               (no mountTableAction / table calls, which need the ListInvoices component).

    Row actions on the list page are the resource table's own Filament actions (InvoicesTable),
    mounted from the v1 "Options" dropdown, so their permission/visibility rules and modals are Filament's.
    v2-only actions (copy, send reminder) follow the v1 entries; v1's "recurring" marker needs an
    invoice -> recurring relation v2 does not have, so it is not shown.
--}}
@php
    use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
    use Modules\Core\Enums\Permission;
    use Modules\Core\Support\LegacyFormat;
    use Modules\Invoices\Enums\InvoiceStatus;
    use Modules\Invoices\Filament\Company\Actions\SendReminderAction;
    use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;
    use Modules\Invoices\Services\InvoiceService;

    $embedded = $embedded ?? false;
    $user = auth()->user();
    $canEdit = $user?->can(Permission::EDIT_INVOICES->value) ?? false;
    $openStatuses = [InvoiceStatus::SENT, InvoiceStatus::VIEWED, InvoiceStatus::PARTIALLY_PAID, InvoiceStatus::OVERDUE];
@endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.status') }}</th>
        <th>{{ trans('ip.invoice') }}</th>
        <th>{{ trans('ip.created') }}</th>
        <th>{{ trans('ip.due_date') }}</th>
        <th>{{ trans('ip.client_name') }}</th>
        <th class="amount">{{ trans('ip.amount') }}</th>
        <th class="amount last">{{ trans('ip.balance') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $invoice)
        @php
            $editUrl = InvoiceResource::getUrl('edit', ['record' => $invoice]);
            $isCredit = (string) $invoice->invoice_sign === '-1';
        @endphp
        <tr wire:key="invoice-row-{{ $invoice->getKey() }}">
            <td>
                <x-core::legacy.label :status="InvoiceResource::legacyStatusClass($invoice->invoice_status)">
                    {{ LegacyFormat::enumLabel($invoice->invoice_status) }}
                    @if ($isCredit)&nbsp;<x-core::legacy.icon name="minus" size="w-[10px] h-[10px]" class="fa-credit-invoice" title="{{ trans('ip.credit_invoice') }}" />@endif
                    @if ($invoice->is_read_only)&nbsp;<x-core::legacy.icon name="read-only" size="w-[10px] h-[10px]" title="{{ trans('ip.read_only') }}" />@endif
                </x-core::legacy.label>
            </td>

            <td>
                <a href="{{ $editUrl }}" title="{{ trans('ip.edit') }}">{{ $invoice->invoice_number ?: $invoice->getKey() }}</a>
            </td>

            <td>{{ LegacyFormat::date($invoice->invoiced_at) }}</td>

            <td>
                <span @class(['font-overdue font-bold text-[#B94A48]' => InvoiceResource::legacyIsOverdue($invoice)])>
                    {{ LegacyFormat::date($invoice->invoice_due_at) }}
                </span>
            </td>

            <td>
                @if ($invoice->customer)
                    <a href="{{ RelationResource::getUrl('view', ['record' => $invoice->customer]) }}" title="{{ trans('ip.view_client') }}">{{ $invoice->customer->company_name }}</a>
                @endif
            </td>

            <td @class(['amount', 'text-danger !text-[#a94442]' => $isCredit])>
                {{ LegacyFormat::currency($invoice->invoice_total, $invoice->customer?->currency_code) }}
            </td>

            <td class="amount last">
                {{ LegacyFormat::currency(InvoiceResource::legacyBalance($invoice), $invoice->customer?->currency_code) }}
            </td>

            <td>
                <x-core::legacy.options>
                    @if ($canEdit && ! $invoice->is_read_only)
                        <x-core::legacy.options-item icon="edit" :href="$editUrl">
                            {{ trans('ip.edit') }}
                        </x-core::legacy.options-item>
                    @endif
                    @unless ($embedded)
                        @if ($user?->can(Permission::DOWNLOAD_INVOICES->value))
                            <x-core::legacy.options-item icon="print" wire:click="mountTableAction('download pdf', '{{ $invoice->getKey() }}')">
                                {{ trans('ip.download_pdf') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if ($user?->can(Permission::EMAIL_INVOICES->value) && app(InvoiceService::class)->hasReminderRecipient($invoice))
                            <x-core::legacy.options-item icon="send" wire:click="mountTableAction('email_invoice', '{{ $invoice->getKey() }}')">
                                {{ trans('ip.send_email') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if ($user?->can(Permission::CREATE_PAYMENTS->value) && in_array($invoice->invoice_status, $openStatuses, true))
                            <x-core::legacy.options-item icon="money" class="invoice-add-payment" data-invoice-id="{{ $invoice->getKey() }}"
                                                         wire:click="mountTableAction('enter_payment', '{{ $invoice->getKey() }}')">
                                {{ trans('ip.enter_payment') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if ($user?->can(Permission::DUPLICATE_INVOICES->value))
                            <x-core::legacy.options-item icon="copy" wire:click="mountTableAction('copy', '{{ $invoice->getKey() }}')">
                                {{ trans('ip.copy_invoice') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if ($user?->can(Permission::EMAIL_INVOICES->value) && SendReminderAction::isOverdue($invoice) && app(InvoiceService::class)->hasReminderRecipient($invoice))
                            <x-core::legacy.options-item icon="bell" wire:click="mountTableAction('send_reminder', '{{ $invoice->getKey() }}')">
                                {{ trans('ip.send_reminder') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if ($user?->can(Permission::DELETE_INVOICES->value) && $invoice->invoice_status !== InvoiceStatus::PAID)
                            <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $invoice->getKey() }}')">
                                {{ trans('ip.delete') }}
                            </x-core::legacy.options-item>
                        @endif
                    @endunless
                </x-core::legacy.options>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
