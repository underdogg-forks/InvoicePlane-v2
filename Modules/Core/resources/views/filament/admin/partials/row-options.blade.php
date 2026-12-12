{{--
    Shared v1 row "Options" dropdown of the admin index tables (Edit link + Delete button),
    as in InvoicePlane v1.7.3 application/modules/tax_rates/views/index.php.
    $record: the row's model. $delete: false when the resource table has no "delete" action
    or it is hidden for this row. Delete mounts the table's own Filament action (its
    confirmation modal replaces v1's confirm()).
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.options>
    @if ($resource::canEdit($record))
        <x-core::legacy.options-item icon="edit" :href="$resource::getUrl('edit', ['record' => $record])">
            {{ trans('ip.edit') }}
        </x-core::legacy.options-item>
    @endif
    @if (($delete ?? true) && $resource::canDelete($record))
        <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $record->getKey() }}')">
            {{ trans('ip.delete') }}
        </x-core::legacy.options-item>
    @endif
</x-core::legacy.options>
