{{--
    Port of InvoicePlane v1.7.3 application/modules/invoice_groups/views/index.php
    Page class: Modules\Core\Filament\Company\Resources\Numberings\Pages\ListNumberings
    (v2 "Numbering" = v1 "invoice group".)

    - "Type" and "Identifier formatting" are v2-only columns placed next to the v1 ones.
    - v1 "New" / "Delete": NumberingResource::canCreate() / canDelete() are false in the company
      panel (numbering schemes are created and deleted by admins), so those controls only render
      if that authorization ever allows them — and the resource has no create page / delete action.
--}}
@php
    use Modules\Core\Support\LegacyFormat;

    $resource = static::getResource();
@endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.invoice_groups')">

        <x-core::legacy.headerbar-item>
            @if ($resource::canCreate() && $resource::hasPage('create'))
                <x-core::legacy.btn variant="primary" size="sm" icon="plus" :href="$resource::getUrl('create')"
                                    aria-label="{{ trans('ip.new') }} {{ $resource::getModelLabel() }}">
                    {{ trans('ip.new') }}
                </x-core::legacy.btn>
            @endif
        </x-core::legacy.headerbar-item>

        <x-core::legacy.headerbar-item>
            <x-core::legacy.pager />
        </x-core::legacy.headerbar-item>

    </x-core::legacy.headerbar>

    <x-core::legacy.content table>

        <x-core::legacy.alerts />

        <x-core::legacy.table striped hover>

            <thead>
            <tr>
                <th>{{ trans('ip.name') }}</th>
                <th>{{ trans('ip.type') }}</th>
                <th>{{ trans('ip.identifier_format') }}</th>
                <th>{{ trans('ip.next_id') }}</th>
                <th>{{ trans('ip.left_pad') }}</th>
                <th>{{ trans('ip.options') }}</th>
            </tr>
            </thead>

            <tbody>
            @forelse ($this->getTableRecords() as $invoiceGroup)
                <tr wire:key="numbering-row-{{ $invoiceGroup->getKey() }}">
                    <td>{{ $invoiceGroup->name }}</td>
                    <td>{{ LegacyFormat::enumLabel($invoiceGroup->type) }}</td>
                    <td>{{ $invoiceGroup->format }}</td>
                    <td>{{ $invoiceGroup->next_id }}</td>
                    <td>{{ $invoiceGroup->left_pad }}</td>
                    <td>
                        <x-core::legacy.options>
                            @if ($resource::canEdit($invoiceGroup))
                                <x-core::legacy.options-item icon="edit" :href="$resource::getUrl('edit', ['record' => $invoiceGroup])">
                                    {{ trans('ip.edit') }}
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

    </x-core::legacy.content>
</x-core::legacy.page>
