{{--
    Expense category table in the InvoicePlane v1.7.3 table layout. v1 had no expenses module;
    this follows application/modules/products/views/partial_products_table.php.
    $records:  iterable<Modules\Expenses\Models\ExpenseCategory>
    $embedded: true when rendered outside the list page (links only, no Filament table actions).

    "Delete" is the resource table's own Filament action (ExpenseCategoriesTable).
--}}
@php
    use Modules\Expenses\Filament\Company\Resources\ExpenseCategories\ExpenseCategoryResource;

    $embedded = $embedded ?? false;
@endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.expense_category') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $category)
        @php $canEdit = ExpenseCategoryResource::canEdit($category); @endphp
        {{-- Same row key as a Filament table row ("<component id>.table.records.<key>"). --}}
        <tr wire:key="{{ $embedded ? 'expense-category-row-' . $category->getKey() : $this->getId() . '.table.records.' . $category->getKey() }}">
            <td>
                @if ($canEdit)
                    <a href="{{ ExpenseCategoryResource::getUrl('edit', ['record' => $category]) }}"><x-core::legacy.icon name="edit" /> {{ $category->category_name }}</a>
                @else
                    {{ $category->category_name }}
                @endif
            </td>
            <td>
                <x-core::legacy.options>
                    @if ($canEdit)
                        <x-core::legacy.options-item icon="edit" :href="ExpenseCategoryResource::getUrl('edit', ['record' => $category])">
                            {{ trans('ip.edit') }}
                        </x-core::legacy.options-item>
                    @endif
                    @if (! $embedded && ExpenseCategoryResource::canDelete($category))
                        <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $category->getKey() }}')">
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
