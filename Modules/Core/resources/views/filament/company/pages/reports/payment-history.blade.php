{{--
    Port of InvoicePlane v1.7.3 application/modules/reports/views/payment_history_index.php (report options)
    and application/views/reports/payment_history.php (report output).
    Page class: Modules\Core\Filament\Company\Pages\Reports\PaymentHistory
    v1 `payment_method_name` -> v2 PaymentMethod enum label, `payment_note` -> `payments.notes`.
--}}
@php use Modules\Core\Support\LegacyFormat; @endphp
<x-core::legacy.page>
    <x-core::legacy.report-options :title="trans('ip.payment_history')">
        @include('core::filament.company.pages.reports.partials.date-range')
    </x-core::legacy.report-options>

    @if ($ran)
        @php
            $results = $this->results();
            $sum = 0;
        @endphp
        <x-core::legacy.report :title="trans('ip.payment_history')" :period="$this->period()" :empty="$results->isEmpty()">
            <tr>
                <th>{{ trans('ip.date') }}</th>
                <th>{{ trans('ip.invoice') }}</th>
                <th>{{ trans('ip.client') }}</th>
                <th>{{ trans('ip.payment_method') }}</th>
                <th>{{ trans('ip.note') }}</th>
                <th class="amount">{{ trans('ip.amount') }}</th>
            </tr>
            @foreach ($results as $result)
                @php $sum += (float) $result->payment_amount; @endphp
                <tr data-payment-id="{{ $result->getKey() }}">
                    <td>{{ LegacyFormat::date($result->paid_at) }}</td>
                    <td>{{ $result->invoice?->invoice_number }}</td>
                    <td>{{ $result->customer?->company_name }}</td>
                    <td>{{ LegacyFormat::enumLabel($result->payment_method) }}</td>
                    <td>{!! nl2br(e($result->notes)) !!}</td>
                    <td class="amount">{{ LegacyFormat::currency($result->payment_amount) }}</td>
                </tr>
            @endforeach
            @if ($results->isNotEmpty())
                <tr class="report-total">
                    <td colspan="5">{{ trans('ip.total') }}</td>
                    <td class="amount">{{ LegacyFormat::currency($sum) }}</td>
                </tr>
            @endif
        </x-core::legacy.report>
    @endif
</x-core::legacy.page>
