<?php

namespace Modules\Projects\Filament\Company\Resources\Tasks\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Projects\Filament\Company\Resources\Tasks\TaskResource;
use Modules\Projects\Models\Project;
use Modules\Projects\Services\TaskService;

/**
 * v1 tasks/form (create).
 */
class CreateTask extends CreateRecord
{
    use HasLegacyLayout;

    protected static string $resource = TaskResource::class;

    protected string $view = 'projects::filament.company.resources.tasks.pages.create-task';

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

    /**
     * v1 projects/view "New task": the create form opens with that project preselected
     * (?project_id=…). Resolved through the company-scoped query, so a foreign id is ignored.
     */
    protected function afterFill(): void
    {
        $projectId = request()->integer('project_id');

        if ($projectId > 0 && Project::query()->whereKey($projectId)->exists()) {
            $this->data['project_id'] = $projectId;
        }
    }

    protected function handleRecordCreation(array $data): Model
    {
        return app(TaskService::class)->createTask($data);
    }
}
