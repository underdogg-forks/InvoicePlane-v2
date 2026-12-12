{{--
    v2-only resource in the v1 index table pattern (InvoicePlane v1.7.3
    application/modules/tax_rates/views/index.php).
    $records: iterable<Modules\Core\Models\Company> (the list page's Filament table records).
--}}
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.name') }}</th>
        <th>{{ trans('ip.search_code') }}</th>
        <th>{{ trans('ip.slug') }}</th>
        <th>{{ trans('ip.vat_id') }}</th>
        <th>{{ trans('ip.id_number') }}</th>
        <th>{{ trans('ip.coc_number') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $company)
        <tr wire:key="company-row-{{ $company->getKey() }}">
            <td>{{ $company->name }}</td>
            <td>{{ $company->search_code }}</td>
            <td>{{ $company->slug }}</td>
            <td>{{ $company->vat_number }}</td>
            <td>{{ $company->id_number }}</td>
            <td>{{ $company->coc_number }}</td>
            <td>
                @include('core::filament.admin.partials.row-options', ['record' => $company])
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
