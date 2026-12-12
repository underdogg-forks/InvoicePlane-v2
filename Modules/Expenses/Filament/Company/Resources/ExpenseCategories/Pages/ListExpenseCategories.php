<?php

namespace Modules\Expenses\Filament\Company\Resources\ExpenseCategories\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Expenses\Filament\Company\Resources\ExpenseCategories\ExpenseCategoryResource;

/**
 * Expense category index in the v1 index layout (headerbar with "New" and the pager above a striped table).
 */
class ListExpenseCategories extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = ExpenseCategoryResource::class;

    protected string $view = 'expenses::filament.company.resources.expense-categories.pages.list-expense-categories';

    /**
     * The v1 headerbar links straight to the create page; no modal create action.
     *
     * @return array<\Filament\Actions\Action>
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
