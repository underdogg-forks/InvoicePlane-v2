{{--
    Port of InvoicePlane v1.7.3 application/modules/products/views/partial_products_table.php
    Used by: Modules\Products\Filament\Company\Resources\Products\Pages\ListProducts (list-products.blade.php)

    $records:  iterable<Modules\Products\Models\Product>
    $embedded: true when rendered outside the products list page (links only, no mountTableAction).
    On the list page each row carries Filament's own table-record wire:key, so Filament's table
    testing helpers (assertCanSeeTableRecords) keep working.

    v2-only: the "Type" column (products.type). v1's SUMEX-only "tariff" column is not shown
    (v2 has no SUMEX setting). The delete entry mounts the resource table's own Filament
    "delete" action (confirmation modal + ProductService::deleteProduct).
--}}
@php
    use Modules\Core\Support\LegacyFormat;
    use Modules\Products\Filament\Company\Resources\ProductCategories\ProductCategoryResource;
    use Modules\Products\Filament\Company\Resources\Products\ProductResource;

    $embedded = $embedded ?? false;
@endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.family') }}</th>
        <th>{{ trans('ip.product_sku') }}</th>
        <th>{{ trans('ip.product_name') }}</th>
        <th>{{ trans('ip.product_type') }}</th>
        <th>{{ trans('ip.product_description') }}</th>
        <th class="amount last">{{ trans('ip.product_price') }}</th>
        <th>{{ trans('ip.product_unit') }}</th>
        <th>{{ trans('ip.tax_rate') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $product)
        @php
            $family = $product->productCategory;
            $canEdit = ProductResource::canEdit($product);
        @endphp
        <tr wire:key="{{ $embedded ? 'product-row-' . $product->getKey() : $this->getId() . '.table.records.' . $product->getKey() }}">
            <td>
                @if ($family)
                    @if (ProductCategoryResource::canEdit($family))
                        <a href="{{ ProductCategoryResource::getUrl('edit', ['record' => $family]) }}"><x-core::legacy.icon name="edit" /> {{ $family->category_name }}</a>
                    @else
                        {{ $family->category_name }}
                    @endif
                @endif
            </td>
            <td>{{ $product->code }}</td>
            <td>
                @if ($canEdit)
                    <a href="{{ ProductResource::getUrl('edit', ['record' => $product]) }}"><x-core::legacy.icon name="edit" /> {{ $product->product_name }}</a>
                @else
                    {{ $product->product_name }}
                @endif
            </td>
            <td>{{ LegacyFormat::enumLabel($product->type) }}</td>
            <td>{!! nl2br(e($product->description)) !!}</td>
            <td class="amount last">{{ LegacyFormat::currency($product->price) }}</td>
            <td>{{ $product->productUnit?->unit_name }}</td>
            <td>{{ $product->taxRate?->name ?? trans('ip.none') }}</td>
            <td>
                <x-core::legacy.options>
                    @if ($canEdit)
                        <x-core::legacy.options-item icon="edit" :href="ProductResource::getUrl('edit', ['record' => $product])">
                            {{ trans('ip.edit') }}
                        </x-core::legacy.options-item>
                    @endif
                    @if (! $embedded && ProductResource::canDelete($product))
                        <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $product->getKey() }}')">
                            {{ trans('ip.delete') }}
                        </x-core::legacy.options-item>
                    @endif
                </x-core::legacy.options>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
