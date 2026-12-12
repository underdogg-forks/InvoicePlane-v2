<?php

namespace Modules\Projects\Filament\Company\Resources\Projects\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Projects\Filament\Company\Resources\Projects\ProjectResource;
use Modules\Projects\Models\Project;
use Modules\Projects\Services\ProjectService;

/**
 * v1 projects/view: headerbar with New task / Edit / Delete, the client panel and the
 * project's task table.
 */
class ViewProject extends ViewRecord
{
    use HasLegacyLayout;

    protected static string $resource = ProjectResource::class;

    protected string $view = 'projects::filament.company.resources.projects.pages.view-project';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make('delete')
                ->visible(fn (): bool => ProjectResource::canDelete($this->getRecord()))
                ->action(function (Project $record): void {
                    app(ProjectService::class)->deleteProject($record);

                    $this->redirect(ProjectResource::getUrl('index'));
                }),
        ];
    }
}
