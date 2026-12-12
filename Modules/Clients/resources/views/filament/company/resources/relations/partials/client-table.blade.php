{{--
    Port of InvoicePlane v1.7.3 application/modules/clients/views/partial_client_table.php
    $records: iterable<Modules\Clients\Models\Relation> (the list page's Filament table records).
    $selectable (optional): show a tick box per row feeding the list page's `selected` Alpine array
    (v2's "merge clients" bulk action; v1 had no bulk actions).
    Row actions are the resource table's own Filament actions (mountTableAction), so permission
    checks and the delete confirmation modal are Filament's.
--}}
@php
    use Modules\Clients\Enums\RelationStatus;
    use Modules\Clients\Enums\RelationType;
    use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
    use Modules\Core\Enums\Permission;
    use Modules\Core\Support\LegacyFormat;
    use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;
    use Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource;

    $user = auth()->user();
@endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        @if ($selectable ?? false)<th class="select-col w-[30px]"><span class="sr-only">{{ trans('ip.select') }}</span></th>@endif
        <th>{{ trans('ip.active') }}</th>
        <th>{{ trans('ip.client_name') }}</th>
        <th>{{ trans('ip.relation_number') }}</th>
        <th>{{ trans('ip.type') }}</th>
        <th>{{ trans('ip.email_address') }}</th>
        <th>{{ trans('ip.contact') }}</th>
        <th class="amount last">{{ trans('ip.balance') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $client)
        <tr wire:key="client-row-{{ $client->getKey() }}">
            @if ($selectable ?? false)
                <td><input type="checkbox" class="client-select" value="{{ $client->getKey() }}" x-model="selected" aria-label="{{ trans('ip.select') }} {{ $client->company_name }}"></td>
            @endif
            <td>
                @if ($client->relation_status === RelationStatus::ACTIVE)
                    <x-core::legacy.label status="active">{{ trans('ip.yes') }}</x-core::legacy.label>
                @else
                    <x-core::legacy.label status="inactive">{{ trans('ip.no') }}</x-core::legacy.label>
                @endif
            </td>
            <td><a href="{{ RelationResource::getUrl('view', ['record' => $client]) }}">{{ $client->company_name }}</a></td>
            <td>{{ $client->relation_number }}</td>
            <td>{{ LegacyFormat::enumLabel($client->relation_type) }}</td>
            <td>{{ $client->email }}</td>
            <td>{{ $client->primaryContact?->full_name }}</td>
            <td class="amount last">{{ LegacyFormat::currency(RelationResource::legacyBalance($client), $client->currency_code) }}</td>
            <td>
                <x-core::legacy.options>
                    <x-core::legacy.options-item icon="eye" :href="RelationResource::getUrl('view', ['record' => $client])">
                        {{ trans('ip.view') }}
                    </x-core::legacy.options-item>
                    @if (RelationResource::canEdit($client))
                        <x-core::legacy.options-item icon="edit" :href="RelationResource::getUrl('edit', ['record' => $client])">
                            {{ trans('ip.edit') }}
                        </x-core::legacy.options-item>
                    @endif
                    @if ($user?->can(Permission::CREATE_QUOTES->value))
                        <x-core::legacy.options-item icon="file" class="client-create-quote" data-client-id="{{ $client->getKey() }}"
                                                     :href="QuoteResource::hasPage('create') ? QuoteResource::getUrl('create', ['customer_id' => $client->getKey()]) : QuoteResource::getUrl('index', ['action' => 'create', 'customer_id' => $client->getKey()])">
                            {{ trans('ip.create_quote') }}
                        </x-core::legacy.options-item>
                    @endif
                    @if ($client->relation_type === RelationType::CUSTOMER && $user?->can(Permission::CREATE_INVOICES->value))
                        <x-core::legacy.options-item icon="file-text" class="client-create-invoice" data-client-id="{{ $client->getKey() }}"
                                                     :href="InvoiceResource::hasPage('create') ? InvoiceResource::getUrl('create', ['customer_id' => $client->getKey()]) : InvoiceResource::getUrl('index', ['action' => 'create', 'customer_id' => $client->getKey()])">
                            {{ trans('ip.create_invoice') }}
                        </x-core::legacy.options-item>
                    @endif
                    @if (RelationResource::canDelete($client) && ! $client->hasLinkedRecords())
                        <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $client->getKey() }}')">
                            {{ trans('ip.delete') }}
                        </x-core::legacy.options-item>
                    @endif
                </x-core::legacy.options>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="{{ ($selectable ?? false) ? 9 : 8 }}" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
