<?php

namespace Modules\Projects\Filament\Company\Resources\Tasks\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Invoices\Models\InvoiceItem;
use Modules\Projects\Filament\Company\Resources\Tasks\TaskResource;
use Modules\Projects\Services\TaskService;

/**
 * v1 tasks/form (edit).
 */
class EditTask extends EditRecord
{
    use HasLegacyLayout;

    protected static string $resource = TaskResource::class;

    protected string $view = 'projects::filament.company.resources.tasks.pages.edit-task';

    /**
     * v1 "task_status == 4": the task was used to generate an invoice. v2 records that as an
     * invoice item pointing at the task.
     */
    public function isInvoiced(): bool
    {
        return InvoiceItem::query()->where('task_id', $this->getRecord()->getKey())->exists();
    }

    /**
     * v1 tasks/form disabled every input of an invoiced task.
     */
    public function form(Schema $schema): Schema
    {
        return parent::form($schema)->disabled(fn (): bool => $this->isInvoiced());
    }

    public function save(bool $shouldRedirect = true, bool $shouldSendSavedNotification = true): void
    {
        $this->authorizeAccess();

        $this->callHook('beforeValidate');
        $data = $this->form->getState();
        $this->callHook('afterValidate');

        $data = $this->mutateFormDataBeforeSave($data);
        $this->callHook('beforeSave');

        $this->record = $this->handleRecordUpdate($this->getRecord(), $data);

        $this->callHook('afterSave');

        if ($shouldSendSavedNotification) {
            $this->getSavedNotification()?->send();
        }

        if ($shouldRedirect) {
            $this->redirect($this->getRedirectUrl());
        }
    }

    /**
     * v1 returns to the index after saving.
     */
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(TaskService::class)->updateTask($record, $data);
    }
}
