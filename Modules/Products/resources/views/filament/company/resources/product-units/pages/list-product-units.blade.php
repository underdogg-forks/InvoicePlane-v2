{{--
    Port of InvoicePlane v1.7.3 application/modules/units/views/index.php
    (v1 "units" = v2 product units; v1 kept this table inline in index.php, so no partial).
    Page class: Modules\Products\Filament\Company\Resources\ProductUnits\Pages\ListProductUnits

    The delete entry mounts the resource table's own Filament "delete" action.
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.units')">

        <x-core::legacy.headerbar-item>
            @if ($resource::canCreate())
                <x-core::legacy.btn variant="primary" size="sm" icon="plus" :href="$resource::getUrl('create')">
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
                <th>{{ trans('ip.unit_name') }}</th>
                <th>{{ trans('ip.unit_name_plrl') }}</th>
                <th>{{ trans('ip.options') }}</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($this->getTableRecords() as $unit)
                <tr wire:key="{{ $this->getId() }}.table.records.{{ $unit->getKey() }}">
                    <td>{{ $unit->unit_name }}</td>
                    <td>{{ $unit->unit_name_plrl }}</td>
                    <td>
                        <x-core::legacy.options>
                            @if ($resource::canEdit($unit))
                                <x-core::legacy.options-item icon="edit" :href="$resource::getUrl('edit', ['record' => $unit])">
                                    {{ trans('ip.edit') }}
                                </x-core::legacy.options-item>
                            @endif
                            @if ($resource::canDelete($unit))
                                <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $unit->getKey() }}')">
                                    {{ trans('ip.delete') }}
                                </x-core::legacy.options-item>
                            @endif
                        </x-core::legacy.options>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
                </tr>
            @endforelse
            </tbody>
        </x-core::legacy.table>

    </x-core::legacy.content>
</x-core::legacy.page>
