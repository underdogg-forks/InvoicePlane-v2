{{--
    Expense category index in the InvoicePlane v1.7.3 index layout. v1 had no expenses module;
    this follows application/modules/products/views/index.php.
    Page class: Modules\Expenses\Filament\Company\Resources\ExpenseCategories\Pages\ListExpenseCategories
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.expense_categories')">

        <x-core::legacy.headerbar-item>
            @if ($resource::canCreate())
                <x-core::legacy.btn variant="primary" size="sm" icon="plus" :href="$resource::getUrl('create')"
                                    aria-label="{{ trans('ip.new') }} {{ trans('ip.expense_category') }}">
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

        <div id="filter_results" class="min-h-[300px]">
            @include('expenses::filament.company.resources.expense-categories.partials.expense-categories-table', ['records' => $this->getTableRecords()])
        </div>

    </x-core::legacy.content>
</x-core::legacy.page>
