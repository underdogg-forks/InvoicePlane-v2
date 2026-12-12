{{--
    v2-only resource in the v1 index table pattern (InvoicePlane v1.7.3
    application/modules/tax_rates/views/index.php).
    $records: iterable<Modules\Payments\Models\MerchantClient> (the list page's Filament table records).
    The resource table has no delete row action, so the Options dropdown only offers Edit.
--}}
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.id') }}</th>
        <th>{{ trans('ip.payment_provider') }}</th>
        <th>{{ trans('ip.client') }}</th>
        <th>{{ trans('ip.merchant_key') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $merchant_client)
        <tr wire:key="merchant-client-row-{{ $merchant_client->getKey() }}">
            <td>{{ $merchant_client->getKey() }}</td>
            <td>{{ $merchant_client->driver }}</td>
            <td>{{ $merchant_client->client_id }}</td>
            <td>{{ $merchant_client->merchant_key }}</td>
            <td>
                @include('core::filament.admin.partials.row-options', ['record' => $merchant_client, 'delete' => false])
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
