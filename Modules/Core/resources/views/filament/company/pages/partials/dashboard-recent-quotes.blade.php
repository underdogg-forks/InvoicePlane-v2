{{--
    Port of the "#panel-recent-quotes" table of InvoicePlane v1.7.3
    application/modules/dashboard/views/index.php — used by the dashboard while the quotes
    module offers no quote table partial. Vars: $quotes. Links only (no Livewire calls).
    v1 `quote_date_created` -> `quoted_at`, client -> `prospect`. The v1 PDF column is omitted
    (no v2 download route to link to from here).
--}}
@php
    use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
    use Modules\Core\Support\LegacyFormat;
    $quoteResource = 'Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource';
@endphp
<x-core::legacy.table hover striped condensed no-margin>
    <thead>
    <tr>
        <th>{{ trans('ip.status') }}</th>
        <th class="min-w-[15%]">{{ trans('ip.date') }}</th>
        <th class="min-w-[15%]">{{ trans('ip.quote') }}</th>
        <th class="min-w-[35%]">{{ trans('ip.client') }}</th>
        <th class="amount">{{ trans('ip.balance') }}</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($quotes as $quote)
        <tr data-quote-id="{{ $quote->getKey() }}">
            <td>
                <x-core::legacy.label :status="LegacyFormat::enumValue($quote->quote_status)">{{ LegacyFormat::enumLabel($quote->quote_status) }}</x-core::legacy.label>
            </td>
            <td>{{ LegacyFormat::date($quote->quoted_at) }}</td>
            <td>
                @if ($href = $this->resourceUrl($quoteResource, 'edit', ['record' => $quote]))
                    <a href="{{ $href }}">{{ $quote->quote_number ?: $quote->getKey() }}</a>
                @else
                    {{ $quote->quote_number ?: $quote->getKey() }}
                @endif
            </td>
            <td>
                @if ($quote->prospect && ($href = $this->resourceUrl(RelationResource::class, 'view', ['record' => $quote->prospect])))
                    <a href="{{ $href }}">{{ $quote->prospect->company_name }}</a>
                @else
                    {{ $quote->prospect?->company_name }}
                @endif
            </td>
            <td class="amount">{{ LegacyFormat::currency($quote->quote_total) }}</td>
        </tr>
    @endforeach
    <tr>
        <td colspan="6" class="text-right small text-[85%]">
            @if ($href = $this->resourceUrl($quoteResource))
                <a href="{{ $href }}">{{ trans('ip.view_all') }}</a>
            @endif
        </td>
    </tr>
    </tbody>
</x-core::legacy.table>
