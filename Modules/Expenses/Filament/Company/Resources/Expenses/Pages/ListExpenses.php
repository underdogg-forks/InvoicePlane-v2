<?php

namespace Modules\Expenses\Filament\Company\Resources\Expenses\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Expenses\Filament\Company\Resources\Expenses\ExpenseResource;

/**
 * Expense index in the v1 index layout (headerbar with "New" and the pager above a striped table).
 */
class ListExpenses extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = ExpenseResource::class;

    protected string $view = 'expenses::filament.company.resources.expenses.pages.list-expenses';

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
