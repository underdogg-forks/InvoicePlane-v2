<?php

namespace Modules\Products\Filament\Company\Resources\ProductUnits\Pages;

use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Products\Filament\Company\Resources\ProductUnits\ProductUnitResource;

/**
 * v1 units/index: headerbar with "New" and the pager above the striped table.
 */
class ListProductUnits extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = ProductUnitResource::class;

    protected string $view = 'products::filament.company.resources.product-units.pages.list-product-units';

    /**
     * The v1 headerbar links straight to the create page; no modal create action.
     *
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
