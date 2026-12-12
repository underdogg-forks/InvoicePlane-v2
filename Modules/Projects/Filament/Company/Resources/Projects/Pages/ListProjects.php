<?php

namespace Modules\Projects\Filament\Company\Resources\Projects\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Projects\Filament\Company\Resources\Projects\ProjectResource;

/**
 * v1 projects/index: headerbar with "New" and the pager above the striped project table.
 */
class ListProjects extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = ProjectResource::class;

    protected string $view = 'projects::filament.company.resources.projects.pages.list-projects';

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
