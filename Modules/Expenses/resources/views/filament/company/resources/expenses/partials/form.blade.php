{{--
    Expense form in the InvoicePlane v1.7.3 form layout. v1 had no expenses module; the two
    panels follow application/modules/products/views/form.php and the item table follows (in a
    simplified form) application/modules/invoices/views/partial_itemlist_table.php with the
    notes / totals row of the v1 invoice view underneath.
    Shared by the create and edit pages.

    $submit: Livewire method that persists the form ("create" / "save").
    Every input is the resource's own Filament form field (ExpenseForm). The schema's discount
    amount / discount percent / tax total / total inputs are not rendered: the expenses table
    has no columns for them, so nothing typed there is ever stored.
--}}
@php
    $resource = static::getResource();
    $expense = $submit === 'save' ? $this->getRecord() : null;
@endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.expense_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="6">
                    <x-core::legacy.panel>
                        <x-slot:heading>
                            @if ($expense)
                                #{{ $expense->getKey() }}&nbsp;{{ $expense->expense_number }}
                            @else
                                {{ trans('ip.create_expense') }}
                            @endif
                        </x-slot:heading>

                        <x-core::legacy.field name="customer_id" />
                        <x-core::legacy.field name="vendor_id" />
                        <x-core::legacy.field name="category_id" />
                        <x-core::legacy.field name="expense_type" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>

                <x-core::legacy.col xs="12" md="6">
                    <x-core::legacy.panel :heading="trans('ip.details')">
                        <x-core::legacy.field name="expense_number" />
                        <x-core::legacy.field name="expense_status" />
                        <x-core::legacy.field name="expensed_at" />
                        <x-core::legacy.field name="expense_amount" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>
            </x-core::legacy.row>

            <x-core::legacy.panel :heading="trans('ip.expense_items')" id="item_table">
                <x-core::legacy.field name="expenseItems" no-margin />
            </x-core::legacy.panel>

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="8">
                    <x-core::legacy.panel :heading="trans('ip.notes')" no-margin>
                        <x-core::legacy.field name="description" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>
                <x-core::legacy.col xs="12" md="4">
                    <x-core::legacy.panel :heading="trans('ip.expense_totals')" no-margin>
                        <x-core::legacy.field name="expense_item_subtotal" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
