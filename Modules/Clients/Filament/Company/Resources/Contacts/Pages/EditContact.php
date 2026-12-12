<?php

namespace Modules\Clients\Filament\Company\Resources\Contacts\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Clients\Filament\Company\Resources\Contacts\ContactResource;
use Modules\Clients\Services\ContactService;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v2-only resource in the v1 form layout (modelled on the "Personal information" /
 * "Contact information" panels of v1 clients/form), edit.
 */
class EditContact extends EditRecord
{
    use HasLegacyLayout;

    protected static string $resource = ContactResource::class;

    protected string $view = 'clients::filament.company.resources.contacts.pages.edit-contact';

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

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(ContactService::class)->updateContact($record, $data);
    }

    /**
     * v1 forms return to the list after saving.
     */
    protected function getRedirectUrl(): ?string
    {
        return ContactResource::getUrl('index');
    }
}
