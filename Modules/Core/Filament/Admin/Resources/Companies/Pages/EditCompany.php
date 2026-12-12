<?php

namespace Modules\Core\Filament\Admin\Resources\Companies\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Filament\Admin\Concerns\HasHorizontalLegacyForm;
use Modules\Core\Filament\Admin\Concerns\RedirectsToIndex;
use Modules\Core\Filament\Admin\Resources\Companies\CompanyResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Core\Services\CompanyService;

class EditCompany extends EditRecord
{
    use HasHorizontalLegacyForm;
    use HasLegacyLayout;
    use RedirectsToIndex;

    protected static string $resource = CompanyResource::class;

    protected string $view = 'core::filament.admin.resources.companies.pages.edit-company';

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
        return app(CompanyService::class)->updateCompany($record, $data);
    }
}
