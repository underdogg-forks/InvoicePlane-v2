{{--
    Port of the "#panel-recent-invoices" table of InvoicePlane v1.7.3
    application/modules/dashboard/views/index.php — used by the dashboard while the invoices
    module offers no invoice table partial. Vars: $invoices (with `paid_total`). Links only.
    v1 `invoice_date_due` -> `invoice_due_at`, `invoice_balance` -> total minus payments.
    v1 recurring / sumex markers and the PDF column have no v2 counterpart here and are omitted.
--}}
@php
    use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
    use Modules\Core\Support\LegacyFormat;
    $invoiceResource = 'Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource';
@endphp
<x-core::legacy.table hover striped condensed no-margin>
    <thead>
    <tr>
        <th>{{ trans('ip.status') }}</th>
        <th class="min-w-[15%]">{{ trans('ip.due_date') }}</th>
        <th class="min-w-[15%]">{{ trans('ip.invoice') }}</th>
        <th class="min-w-[35%]">{{ trans('ip.client') }}</th>
        <th class="amount">{{ trans('ip.balance') }}</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($invoices as $invoice)
        @php
            $status = LegacyFormat::enumValue($invoice->invoice_status);
            $isOverdue = $invoice->invoice_due_at && $invoice->invoice_due_at->isPast() && ! in_array($status, ['draft', 'paid'], true);
            $balance = ((float) $invoice->invoice_total - (float) $invoice->paid_total) * ((int) ($invoice->invoice_sign ?: 1));
        @endphp
        <tr data-invoice-id="{{ $invoice->getKey() }}">
            <td>
                <x-core::legacy.label :status="$status">
                    {{ LegacyFormat::enumLabel($invoice->invoice_status) }}
                    @if ((string) $invoice->invoice_sign === '-1')&nbsp;<x-core::legacy.icon name="minus" title="{{ trans('ip.credit_invoice') }}" size="w-[10px] h-[10px]" />@endif
                    @if ($invoice->is_read_only)&nbsp;<x-core::legacy.icon name="read-only" title="{{ trans('ip.read_only') }}" size="w-[10px] h-[10px]" />@endif
                </x-core::legacy.label>
            </td>
            <td><span @class(['font-overdue font-bold text-[#B94A48]' => $isOverdue])>{{ LegacyFormat::date($invoice->invoice_due_at) }}</span></td>
            <td>
                @if ($href = $this->resourceUrl($invoiceResource, 'edit', ['record' => $invoice]))
                    <a href="{{ $href }}">{{ $invoice->invoice_number ?: $invoice->getKey() }}</a>
                @else
                    {{ $invoice->invoice_number ?: $invoice->getKey() }}
                @endif
            </td>
            <td>
                @if ($invoice->customer && ($href = $this->resourceUrl(RelationResource::class, 'view', ['record' => $invoice->customer])))
                    <a href="{{ $href }}">{{ $invoice->customer->company_name }}</a>
                @else
                    {{ $invoice->customer?->company_name }}
                @endif
            </td>
            <td class="amount">{{ LegacyFormat::currency($balance) }}</td>
        </tr>
    @endforeach
    <tr>
        <td colspan="6" class="text-right small text-[85%]">
            @if ($href = $this->resourceUrl($invoiceResource))
                <a href="{{ $href }}">{{ trans('ip.view_all') }}</a>
            @endif
        </td>
    </tr>
    </tbody>
</x-core::legacy.table>
