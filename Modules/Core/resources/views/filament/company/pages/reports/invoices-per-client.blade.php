{{--
    Port of InvoicePlane v1.7.3 application/modules/reports/views/invoices_per_client_index.php (report options)
    and application/views/reports/invoices_per_client.php (report output).
    Page class: Modules\Core\Filament\Company\Pages\Reports\InvoicesPerClient
--}}
@php use Modules\Core\Support\LegacyFormat; @endphp
<x-core::legacy.page>
    <x-core::legacy.report-options :title="trans('ip.invoices_per_client')">
        @include('core::filament.company.pages.reports.partials.date-range')
    </x-core::legacy.report-options>

    @if ($ran)
        @php $results = $this->results(); @endphp
        <x-core::legacy.report :title="trans('ip.invoices_per_client')" :period="$this->period()" :empty="$results->isEmpty()">
            @foreach ($results as $result)
                <tr class="report-client" data-client-id="{{ $result['client_id'] }}">
                    <th>{{ $result['client'] }}</th>
                    <th></th>
                    <th></th>
                </tr>
                @foreach ($result['invoices'] as $invoice)
                    <tr data-invoice-id="{{ $invoice->getKey() }}">
                        <td>{{ LegacyFormat::date($invoice->invoiced_at) }}</td>
                        <td>{{ $invoice->invoice_number }}</td>
                        <td class="amount">{{ LegacyFormat::currency($invoice->invoice_total) }}</td>
                    </tr>
                @endforeach
            @endforeach
        </x-core::legacy.report>
    @endif
</x-core::legacy.page>
