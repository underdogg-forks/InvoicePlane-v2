{{--
    Port of InvoicePlane v1.7.3 application/modules/reports/views/invoice_aging_index.php (report options)
    and application/views/reports/invoice_aging.php (report output).
    Page class: Modules\Core\Filament\Company\Pages\Reports\InvoiceAging
--}}
@php use Modules\Core\Support\LegacyFormat; @endphp
<x-core::legacy.page>
    <x-core::legacy.report-options :title="trans('ip.invoice_aging')" :spaced-icon="false" />

    @if ($ran)
        @php $results = $this->results(); @endphp
        <x-core::legacy.report :title="trans('ip.invoice_aging')" :empty="$results->isEmpty()">
            <tr>
                <th>{{ trans('ip.client') }}</th>
                <th class="amount">{{ trans('ip.invoice_aging_1_15') }}</th>
                <th class="amount">{{ trans('ip.invoice_aging_16_30') }}</th>
                <th class="amount">{{ trans('ip.invoice_aging_above_30') }}</th>
                <th class="amount">{{ trans('ip.total') }}</th>
            </tr>
            @foreach ($results as $result)
                <tr data-client-id="{{ $result['client_id'] }}">
                    <td>{{ $result['client'] }}</td>
                    <td class="amount">{{ LegacyFormat::currency($result['range_1']) }}</td>
                    <td class="amount">{{ LegacyFormat::currency($result['range_2']) }}</td>
                    <td class="amount">{{ LegacyFormat::currency($result['range_3']) }}</td>
                    <td class="amount">{{ LegacyFormat::currency($result['total_balance']) }}</td>
                </tr>
            @endforeach
        </x-core::legacy.report>
    @endif
</x-core::legacy.page>
