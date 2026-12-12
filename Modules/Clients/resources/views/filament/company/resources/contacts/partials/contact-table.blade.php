{{--
    v2-only resource in the v1 table layout, modelled on InvoicePlane v1.7.3
    application/modules/clients/views/partial_client_table.php
    Rendered by pages/list-contacts.blade.php (page class …\Contacts\Pages\ListContacts).
    $records: iterable<Modules\Clients\Models\Contact> (the list page's Filament table records).
    $embedded: true when rendered outside the list page — then only links are used.

    Columns follow the client table (name / email / phone / options); the v1 client-only
    columns (active, balance) do not apply to a contact. "Delete" mounts the table's own
    `delete` action (Filament confirmation modal).
--}}
@php
    use Modules\Clients\Filament\Company\Resources\Contacts\ContactResource;
    use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
    use Modules\Core\Support\LegacyFormat;

    $embedded = $embedded ?? false;

    if ($records instanceof \Illuminate\Contracts\Pagination\Paginator) {
        $records->getCollection()->loadMissing(['relation', 'communications']);
    }
@endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.contact_name') }}</th>
        <th>{{ trans('ip.client_name') }}</th>
        <th>{{ trans('ip.email_address') }}</th>
        <th>{{ trans('ip.phone_number') }}</th>
        <th>{{ trans('ip.gender') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $contact)
        <tr wire:key="contact-row-{{ $contact->getKey() }}">
            <td>
                @if (ContactResource::canEdit($contact))
                    <a href="{{ ContactResource::getUrl('edit', ['record' => $contact]) }}">{{ $contact->full_name }}</a>
                @else
                    {{ $contact->full_name }}
                @endif
            </td>
            <td>
                @if ($contact->relation && RelationResource::canViewAny())
                    <a href="{{ RelationResource::getUrl('view', ['record' => $contact->relation]) }}">{{ $contact->relation->company_name }}</a>
                @else
                    {{ $contact->relation?->company_name }}
                @endif
            </td>
            <td>{{ $contact->primary_email }}</td>
            <td>{{ $contact->primary_phone }}</td>
            <td>{{ LegacyFormat::enumLabel($contact->gender) }}</td>
            <td>
                <x-core::legacy.options>
                    @if (ContactResource::canEdit($contact))
                        <x-core::legacy.options-item icon="edit" :href="ContactResource::getUrl('edit', ['record' => $contact])">
                            {{ trans('ip.edit') }}
                        </x-core::legacy.options-item>
                    @endif
                    @if (! $embedded && ContactResource::canDelete($contact))
                        <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $contact->getKey() }}')">
                            {{ trans('ip.delete') }}
                        </x-core::legacy.options-item>
                    @endif
                </x-core::legacy.options>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
