{{--
    Port of InvoicePlane v1.7.3 application/modules/reports/views/sales_by_client_index.php (report options)
    and application/views/reports/sales_by_client.php (report output).
    Page class: Modules\Core\Filament\Company\Pages\Reports\SalesByClient
--}}
@php use Modules\Core\Support\LegacyFormat; @endphp
<x-core::legacy.page>
    <x-core::legacy.report-options :title="trans('ip.sales_by_client')">
        @include('core::filament.company.pages.reports.partials.date-range')
    </x-core::legacy.report-options>

    @if ($ran)
        @php $results = $this->results(); @endphp
        <x-core::legacy.report :title="trans('ip.sales_by_client')" :period="$this->period()" :empty="$results->isEmpty()">
            <tr>
                <th>{{ trans('ip.client') }}</th>
                <th class="amount">{{ trans('ip.invoice_count') }}</th>
                <th class="amount">{{ trans('ip.sales') }}</th>
                <th class="amount">{{ trans('ip.sales_with_tax') }}</th>
            </tr>
            @foreach ($results as $result)
                <tr data-client-id="{{ $result['client_id'] }}">
                    <td>{{ $result['client'] }}</td>
                    <td class="amount">{{ $result['invoice_count'] }}</td>
                    <td class="amount">{{ LegacyFormat::currency($result['sales']) }}</td>
                    <td class="amount">{{ LegacyFormat::currency($result['sales_with_tax']) }}</td>
                </tr>
            @endforeach
        </x-core::legacy.report>
    @endif
</x-core::legacy.page>
