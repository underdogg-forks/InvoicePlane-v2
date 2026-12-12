{{--
    Port of InvoicePlane v1.7.3 application/modules/products/views/partial_product_table_modal.php
    — the table inside v1's "Add product" picker (modal_product_lookups.php). The modal itself
    (family filter, search, submit) belongs to the invoice/quote item-table screens; this is only
    the reusable table.

    $products: iterable<Modules\Products\Models\Product>
    $model:    optional Livewire property (array of ids) the checkboxes bind to, e.g. "productIds"
               → wire:model="productIds". Without it the checkboxes are plain name="product_ids[]".
    As in v1 a click anywhere on a row toggles its checkbox.
--}}
@php
    use Modules\Core\Support\LegacyFormat;

    $model = $model ?? null;
@endphp
<x-core::legacy.table id="products_table" striped hover bordered>
    <tbody>
    <tr>
        <th>&nbsp;</th>
        <th>{{ trans('ip.product_sku') }}</th>
        <th>{{ trans('ip.family_name') }}</th>
        <th>{{ trans('ip.product_name') }}</th>
        <th>{{ trans('ip.product_description') }}</th>
        <th class="amount">{{ trans('ip.product_price') }}</th>
    </tr>
    @foreach ($products as $product)
        <tr class="product cursor-pointer" wire:key="product-lookup-row-{{ $product->getKey() }}"
            x-data x-on:click="if ($event.target.type !== 'checkbox') { $refs.check.click() }">
            <td class="text-left">
                <input type="checkbox" name="product_ids[]" value="{{ $product->getKey() }}" x-ref="check"
                       @if ($model) wire:model="{{ $model }}" @endif>
            </td>
            <td class="whitespace-nowrap text-left"><b>{{ $product->code }}</b></td>
            <td><b>{{ $product->productCategory?->category_name }}</b></td>
            <td><b>{{ $product->product_name }}</b></td>
            <td>{!! nl2br(e($product->description)) !!}</td>
            <td class="amount">{{ LegacyFormat::currency($product->price) }}</td>
        </tr>
    @endforeach
    </tbody>
</x-core::legacy.table>
