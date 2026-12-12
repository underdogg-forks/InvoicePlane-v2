<?php

namespace Modules\Core\Filament\Admin\Resources\Numberings\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Admin\Resources\Numberings\NumberingResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 index layout: headerbar with "New" + pager above the striped table.
 */
class ListNumberings extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = NumberingResource::class;

    protected string $view = 'core::filament.admin.resources.numberings.pages.list-numberings';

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
