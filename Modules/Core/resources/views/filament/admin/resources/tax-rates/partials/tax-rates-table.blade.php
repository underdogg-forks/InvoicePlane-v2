{{--
    Port of the table in InvoicePlane v1.7.3 application/modules/tax_rates/views/index.php
    $records: iterable<Modules\Core\Models\TaxRate> (the list page's Filament table records).
    v1 columns: name, percent, options. v2-only columns (code, type, active) follow the v1 ones.
--}}
@php use Modules\Core\Support\LegacyFormat; @endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.tax_rate_name') }}</th>
        <th>{{ trans('ip.tax_rate_percent') }}</th>
        <th>{{ trans('ip.code') }}</th>
        <th>{{ trans('ip.tax_rate_type') }}</th>
        <th>{{ trans('ip.active') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $tax_rate)
        <tr wire:key="tax-rate-row-{{ $tax_rate->getKey() }}">
            <td>{{ $tax_rate->name }}</td>
            <td>{{ LegacyFormat::amount($tax_rate->rate) }}%</td>
            <td>{{ $tax_rate->code }}</td>
            <td>{{ LegacyFormat::enumLabel($tax_rate->tax_rate_type) }}</td>
            <td>
                @if ($tax_rate->is_active)
                    <x-core::legacy.label status="active">{{ trans('ip.yes') }}</x-core::legacy.label>
                @else
                    <x-core::legacy.label status="inactive">{{ trans('ip.no') }}</x-core::legacy.label>
                @endif
            </td>
            <td>
                @include('core::filament.admin.partials.row-options', ['record' => $tax_rate])
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
