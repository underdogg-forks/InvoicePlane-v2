{{--
    Port of InvoicePlane v1.7.3 application/modules/payments/views/partial_payments_table.php
    Used by: Modules\Payments\Filament\Company\Resources\Payments\Pages\ListPayments (list-payments.blade.php)
             and, embedded, by the client view page ("Payments" tab).

    $records:  iterable<Modules\Payments\Models\Payment>
    $embedded: true when rendered outside the payments list page — then only links are used
               (no mountTableAction), so the v1 "Delete" entry is left out.
    On the list page each row carries Filament's own table-record wire:key, so Filament's table
    testing helpers (assertCanSeeTableRecords) keep working.

    v2-only: the "Status" column (payments.payment_status) sits next to the payment method.
    The delete entry mounts the resource table's own Filament "delete" action (confirmation
    modal + PaymentService::deletePayment).
--}}
@php
    use Illuminate\Support\Str;
    use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
    use Modules\Core\Support\LegacyFormat;
    use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;
    use Modules\Payments\Enums\PaymentStatus;
    use Modules\Payments\Filament\Company\Resources\Payments\PaymentResource;

    $embedded = $embedded ?? false;
    $invoicePage = InvoiceResource::hasPage('view') ? 'view' : 'edit';
    // PaymentStatus::label() returns either plain text or an "ip.*" key that may not exist yet.
    $statusLabel = function (mixed $status): string {
        if (! $status instanceof PaymentStatus) {
            return (string) $status;
        }
        $label = trans($status->label());

        return str_starts_with($label, 'ip.') ? Str::headline($status->value) : $label;
    };
@endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.payment_date') }}</th>
        <th>{{ trans('ip.invoice_date') }}</th>
        <th>{{ trans('ip.invoice') }}</th>
        <th>{{ trans('ip.client') }}</th>
        <th class="amount last">{{ trans('ip.amount') }}</th>
        <th>{{ trans('ip.payment_method') }}</th>
        <th>{{ trans('ip.status') }}</th>
        <th>{{ trans('ip.note') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $payment)
        @php
            $invoice = $payment->invoice;
            $client = $invoice?->customer ?? $payment->customer;
        @endphp
        <tr wire:key="{{ $embedded ? 'payment-row-' . $payment->getKey() : $this->getId() . '.table.records.' . $payment->getKey() }}">
            <td>{{ LegacyFormat::date($payment->paid_at) }}</td>
            <td>{{ LegacyFormat::date($invoice?->invoiced_at) }}</td>
            <td>
                @if ($invoice)
                    <a href="{{ InvoiceResource::getUrl($invoicePage, ['record' => $invoice]) }}">{{ $invoice->invoice_number ?? '#' . $invoice->getKey() }}</a>
                @endif
            </td>
            <td>
                @if ($client)
                    <a href="{{ RelationResource::getUrl('view', ['record' => $client]) }}" title="{{ trans('ip.view_client') }}">{{ $client->company_name }}</a>
                @endif
            </td>
            <td class="amount last">{{ LegacyFormat::currency($payment->payment_amount, $client?->currency_code) }}</td>
            <td>{{ LegacyFormat::enumLabel($payment->payment_method) }}</td>
            <td>{{ $statusLabel($payment->payment_status) }}</td>
            <td>{{ $payment->getAttribute('notes') }}</td>
            <td>
                <x-core::legacy.options>
                    @if (PaymentResource::canEdit($payment))
                        <x-core::legacy.options-item icon="edit" :href="PaymentResource::getUrl('edit', ['record' => $payment])">
                            {{ trans('ip.edit') }}
                        </x-core::legacy.options-item>
                    @endif
                    @if (! $embedded && PaymentResource::canDelete($payment))
                        <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $payment->getKey() }}')">
                            {{ trans('ip.delete') }}
                        </x-core::legacy.options-item>
                    @endif
                </x-core::legacy.options>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
