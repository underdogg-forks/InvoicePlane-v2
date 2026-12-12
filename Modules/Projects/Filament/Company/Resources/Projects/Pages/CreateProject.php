<?php

namespace Modules\Projects\Filament\Company\Resources\Projects\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Projects\Filament\Company\Resources\Projects\ProjectResource;
use Modules\Projects\Services\ProjectService;

/**
 * v1 projects/form (create).
 */
class CreateProject extends CreateRecord
{
    use HasLegacyLayout;

    protected static string $resource = ProjectResource::class;

    protected string $view = 'projects::filament.company.resources.projects.pages.create-project';

    public function create(bool $another = false): void
    {
        $this->authorizeAccess();

        $this->callHook('beforeValidate');
        $data = $this->form->getState();
        $this->callHook('afterValidate');

        $data = $this->mutateFormDataBeforeCreate($data);
        $this->callHook('beforeCreate');

        $this->record = $this->handleRecordCreation($data);

        $this->callHook('afterCreate');
        $this->rememberData();

        $this->getCreatedNotification()?->send();

        if ($another) {
            $this->form->model($this->getRecord()::class);
            $this->record = null;
            $this->fillForm();

            return;
        }

        $this->redirect($this->getRedirectUrl());
    }

    /**
     * v1 returns to the index after saving.
     */
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function handleRecordCreation(array $data): Model
    {
        return app(ProjectService::class)->createProject($data);
    }
}
