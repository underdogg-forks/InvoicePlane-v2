<?php

namespace Modules\Products\Filament\Company\Resources\ProductCategories\Pages;

use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Products\Filament\Company\Resources\ProductCategories\ProductCategoryResource;

/**
 * v1 families/index: headerbar with "New" and the pager above the striped table.
 */
class ListProductCategories extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = ProductCategoryResource::class;

    protected string $view = 'products::filament.company.resources.product-categories.pages.list-product-categories';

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
