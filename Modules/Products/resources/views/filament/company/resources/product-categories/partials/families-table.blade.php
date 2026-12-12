{{--
    Port of InvoicePlane v1.7.3 application/modules/families/views/partial_families_table.php
    (v1 "families" = v2 product categories).
    Used by: Modules\Products\Filament\Company\Resources\ProductCategories\Pages\ListProductCategories

    $records:  iterable<Modules\Products\Models\ProductCategory>
    $embedded: true when rendered outside the list page (links only, no mountTableAction).
    On the list page each row carries Filament's own table-record wire:key, so Filament's table
    testing helpers (assertCanSeeTableRecords) keep working.
    The delete entry mounts the resource table's own Filament "delete" action.
--}}
@php
    use Modules\Products\Filament\Company\Resources\ProductCategories\ProductCategoryResource;

    $embedded = $embedded ?? false;
@endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.family_name') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $family)
        @php $canEdit = ProductCategoryResource::canEdit($family); @endphp
        <tr wire:key="{{ $embedded ? 'family-row-' . $family->getKey() : $this->getId() . '.table.records.' . $family->getKey() }}">
            <td>
                @if ($canEdit)
                    <a href="{{ ProductCategoryResource::getUrl('edit', ['record' => $family]) }}"><x-core::legacy.icon name="edit" /> {{ $family->category_name }}</a>
                @else
                    {{ $family->category_name }}
                @endif
            </td>
            <td>
                <x-core::legacy.options>
                    @if ($canEdit)
                        <x-core::legacy.options-item icon="edit" :href="ProductCategoryResource::getUrl('edit', ['record' => $family])">
                            {{ trans('ip.edit') }}
                        </x-core::legacy.options-item>
                    @endif
                    @if (! $embedded && ProductCategoryResource::canDelete($family))
                        <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $family->getKey() }}')">
                            {{ trans('ip.delete') }}
                        </x-core::legacy.options-item>
                    @endif
                </x-core::legacy.options>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="2" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
