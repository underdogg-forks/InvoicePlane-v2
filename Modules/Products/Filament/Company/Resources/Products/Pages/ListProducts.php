<?php

namespace Modules\Products\Filament\Company\Resources\Products\Pages;

use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Products\Filament\Company\Resources\Products\ProductResource;

/**
 * v1 products/index: headerbar with "New" and the pager above the striped table.
 */
class ListProducts extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = ProductResource::class;

    protected string $view = 'products::filament.company.resources.products.pages.list-products';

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
