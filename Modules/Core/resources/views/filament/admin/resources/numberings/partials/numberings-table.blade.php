{{--
    Port of the table in InvoicePlane v1.7.3 application/modules/invoice_groups/views/index.php
    $records: iterable<Modules\Core\Models\Numbering> (the list page's Filament table records).
    v1 columns: name, next id, left pad, options. v2-only columns (type, prefix, format) follow the v1 ones.
--}}
@php use Modules\Core\Support\LegacyFormat; @endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.name') }}</th>
        <th>{{ trans('ip.next_id') }}</th>
        <th>{{ trans('ip.left_pad') }}</th>
        <th>{{ trans('ip.type') }}</th>
        <th>{{ trans('ip.numbering_prefix') }}</th>
        <th>{{ trans('ip.identifier_format') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $invoice_group)
        <tr wire:key="numbering-row-{{ $invoice_group->getKey() }}">
            <td>{{ $invoice_group->name }}</td>
            <td>{{ $invoice_group->next_id }}</td>
            <td>{{ $invoice_group->left_pad }}</td>
            <td>{{ LegacyFormat::enumLabel($invoice_group->type) }}</td>
            <td>{{ $invoice_group->prefix }}</td>
            <td>{{ $invoice_group->format }}</td>
            <td>
                @include('core::filament.admin.partials.row-options', ['record' => $invoice_group])
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
