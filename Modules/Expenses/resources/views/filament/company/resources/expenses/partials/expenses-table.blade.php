{{--
    Expense table in the InvoicePlane v1.7.3 table layout. v1 had no expenses module; this
    follows application/modules/products/views/partial_products_table.php (striped table,
    edit links, amount column, "Options" dropdown) with the v1 status labels.
    $records:  iterable<Modules\Expenses\Models\Expense>
    $embedded: true when rendered outside the list page (links only, no Filament table actions).

    Row actions other than "edit" are the resource table's own Filament actions (ExpensesTable),
    mounted with mountTableAction under the same permissions.
--}}
@php
    use Modules\Core\Enums\Permission;
    use Modules\Core\Support\LegacyFormat;
    use Modules\Expenses\Filament\Company\Resources\ExpenseCategories\ExpenseCategoryResource;
    use Modules\Expenses\Filament\Company\Resources\Expenses\ExpenseResource;

    $embedded = $embedded ?? false;
    $user = auth()->user();
    // v1 status label colours for the expense statuses.
    $statusClasses = ['draft' => 'draft', 'submitted' => 'sent', 'approved' => 'approved', 'reimbursed' => 'paid', 'billed' => 'viewed', 'paid' => 'paid'];
@endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.status') }}</th>
        <th>{{ trans('ip.expense_number') }}</th>
        <th>{{ trans('ip.date') }}</th>
        <th>{{ trans('ip.category') }}</th>
        <th>{{ trans('ip.type') }}</th>
        <th>{{ trans('ip.client_name') }}</th>
        <th>{{ trans('ip.vendor') }}</th>
        <th class="amount last">{{ trans('ip.amount') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $expense)
        @php $canEdit = ExpenseResource::canEdit($expense); @endphp
        {{-- Same row key as a Filament table row ("<component id>.table.records.<key>"). --}}
        <tr wire:key="{{ $embedded ? 'expense-row-' . $expense->getKey() : $this->getId() . '.table.records.' . $expense->getKey() }}">
            <td>
                <x-core::legacy.label :status="$statusClasses[LegacyFormat::enumValue($expense->expense_status)] ?? 'default'">
                    {{ LegacyFormat::enumLabel($expense->expense_status) }}
                </x-core::legacy.label>
            </td>
            <td>
                @if ($canEdit)
                    <a href="{{ ExpenseResource::getUrl('edit', ['record' => $expense]) }}"><x-core::legacy.icon name="edit" /> {{ $expense->expense_number }}</a>
                @else
                    {{ $expense->expense_number }}
                @endif
            </td>
            <td>{{ LegacyFormat::date($expense->expensed_at) }}</td>
            <td>
                @if ($expense->expenseCategory && $canEdit)
                    <a href="{{ ExpenseCategoryResource::getUrl('edit', ['record' => $expense->expenseCategory]) }}"><x-core::legacy.icon name="edit" /> {{ $expense->expenseCategory->category_name }}</a>
                @else
                    {{ $expense->expenseCategory?->category_name }}
                @endif
            </td>
            <td>{{ LegacyFormat::enumLabel($expense->expense_type) }}</td>
            <td>{{ $expense->customer?->company_name }}</td>
            <td>{{ $expense->vendor?->company_name ?? trans('ip.none') }}</td>
            <td class="amount last">{{ LegacyFormat::currency($expense->expense_amount) }}</td>
            <td>
                <x-core::legacy.options>
                    @if ($canEdit)
                        <x-core::legacy.options-item icon="edit" :href="ExpenseResource::getUrl('edit', ['record' => $expense])">
                            {{ trans('ip.edit') }}
                        </x-core::legacy.options-item>
                    @endif
                    @unless ($embedded)
                        @if ($user?->can(Permission::APPROVE_EXPENSES->value))
                            <x-core::legacy.options-item icon="thumbs-up" wire:click="mountTableAction('approve', '{{ $expense->getKey() }}')">
                                {{ trans('ip.approve') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if ($user?->can(Permission::REJECT_EXPENSES->value))
                            <x-core::legacy.options-item icon="thumbs-down" wire:click="mountTableAction('reject', '{{ $expense->getKey() }}')">
                                {{ trans('ip.reject') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if ($user?->can(Permission::DUPLICATE_EXPENSES->value))
                            <x-core::legacy.options-item icon="copy" wire:click="mountTableAction('duplicate', '{{ $expense->getKey() }}')">
                                {{ trans('ip.duplicate') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if (ExpenseResource::canDelete($expense))
                            <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $expense->getKey() }}')">
                                {{ trans('ip.delete') }}
                            </x-core::legacy.options-item>
                        @endif
                    @endunless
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
