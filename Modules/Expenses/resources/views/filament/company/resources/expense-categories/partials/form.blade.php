{{--
    Expense category form in the InvoicePlane v1.7.3 form layout. v1 had no expenses module;
    this follows application/modules/products/views/form.php (headerbar Save / Cancel, one panel).
    Shared by the create and edit pages.

    $submit: Livewire method that persists the form ("create" / "save").
    The input is the resource's own Filament form field (ExpenseCategoryForm).
--}}
@php
    $resource = static::getResource();
    $category = $submit === 'save' ? $this->getRecord() : null;
@endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.expense_categories')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="6">
                    <x-core::legacy.panel>
                        <x-slot:heading>
                            @if ($category)
                                #{{ $category->getKey() }}&nbsp;{{ $category->category_name }}
                            @else
                                {{ trans('ip.new') }} {{ trans('ip.expense_category') }}
                            @endif
                        </x-slot:heading>

                        <x-core::legacy.field name="category_name" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
