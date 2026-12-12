<?php

namespace Modules\Core\Filament\Admin\Resources\Companies\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Admin\Resources\Companies\CompanyResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 index layout: headerbar with "New" + pager above the striped table.
 */
class ListCompanies extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = CompanyResource::class;

    protected string $view = 'core::filament.admin.resources.companies.pages.list-companies';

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
