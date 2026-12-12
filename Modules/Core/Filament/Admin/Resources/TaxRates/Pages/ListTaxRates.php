<?php

namespace Modules\Core\Filament\Admin\Resources\TaxRates\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Admin\Resources\TaxRates\TaxRateResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 index layout: headerbar with "New" + pager above the striped table.
 */
class ListTaxRates extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = TaxRateResource::class;

    protected string $view = 'core::filament.admin.resources.tax-rates.pages.list-tax-rates';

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
