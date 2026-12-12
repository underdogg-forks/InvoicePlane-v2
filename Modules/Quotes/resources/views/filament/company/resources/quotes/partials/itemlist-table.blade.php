{{--
    Port of InvoicePlane v1.7.3 application/modules/quotes/views/partial_itemlist_table.php
    (+ partial_itemlist_table_quote_discount.php for the "global discount" totals row).
    Included by pages/edit-quote. $quote: Modules\Quotes\Models\Quote.

    The item rows are the form's real Filament repeater ("quoteItems", a table repeater whose
    inputs carry v1's input-group captions), rendered inside v1's "#item_table" wrapper. v1's
    "Add new row" button (.btn_add_row) mounts the repeater's add action and "Add product"
    (.btn_add_product) mounts the page's product lookup action. Below it sits v1's bordered totals table.

    v1 item inputs without a v2 form field (item description, product unit, tax rate, per-item
    tax/total read-outs) are not shown; "quote tax" rows (legacy calculation) have no v2 counterpart.
    As in v1, the totals show the saved values and refresh after Save.
    v1's alternative partial_itemlist_responsive.php (setting "show_responsive_itemlist") is covered
    by this same view: the table repeater collapses to stacked rows on narrow screens by itself.
--}}
@php
    use Modules\Core\Support\LegacyFormat;

    $currency = $quote->prospect?->currency_code;
@endphp
<br>
<div id="item_table" class="items table-responsive">
    <x-core::legacy.field name="quoteItems" no-margin />
</div>

<br>

<x-core::legacy.row>
    <x-core::legacy.col xs="12" md="4">
        <x-core::legacy.btn-group>
            {{-- Mounts the repeater's own "add" action (its built-in button is hidden by legacy.css). --}}
            <x-core::legacy.btn size="sm" icon="plus" class="btn_add_row"
                                wire:click="mountAction('add', {}, { schemaComponent: 'form.quoteItems' })">
                {{ trans('ip.add_new_row') }}
            </x-core::legacy.btn>
            <x-core::legacy.btn size="sm" icon="database" class="btn_add_product" wire:click="mountAction('add_product')">
                {{ trans('ip.add_product') }}
            </x-core::legacy.btn>
        </x-core::legacy.btn-group>
    </x-core::legacy.col>

    <x-core::legacy.col xs="12" class="lg:hidden"><br></x-core::legacy.col>

    <x-core::legacy.col xs="12" md="8" lg="6" class="lg:col-start-5 xl:col-start-7">
        <x-core::legacy.table bordered :responsive="false" class="quote-totals text-right [&_td]:!text-right">
            <tr>
                <td class="td-vert-middle w-[40%]">{{ trans('ip.global_discount') }}</td>
                <td class="w-[60%]">
                    <div class="flex items-start justify-end gap-[6px]">
                        <x-core::legacy.field name="quote_discount_amount" class="discount-field min-w-0 flex-1" no-margin />
                        <x-core::legacy.field name="quote_discount_percent" class="discount-field min-w-0 flex-1" no-margin />
                    </div>
                </td>
            </tr>
            <tr>
                <td>{{ trans('ip.subtotal') }}</td>
                <td class="amount">{{ LegacyFormat::currency($quote->quote_item_subtotal, $currency) }}</td>
            </tr>
            <tr>
                <td>{{ trans('ip.item_tax') }}</td>
                <td class="amount">{{ LegacyFormat::currency((float) $quote->item_tax_total + (float) $quote->quote_tax_total, $currency) }}</td>
            </tr>
            <tr>
                <td><b>{{ trans('ip.total') }}</b></td>
                <td class="amount"><b>{{ LegacyFormat::currency($quote->quote_total, $currency) }}</b></td>
            </tr>
        </x-core::legacy.table>
    </x-core::legacy.col>
</x-core::legacy.row>
