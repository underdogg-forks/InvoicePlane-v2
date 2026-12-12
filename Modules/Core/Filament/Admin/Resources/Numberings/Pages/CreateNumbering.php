<?php

namespace Modules\Core\Filament\Admin\Resources\Numberings\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Filament\Admin\Concerns\RedirectsToIndex;
use Modules\Core\Filament\Admin\Resources\Numberings\NumberingResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Core\Services\NumberingService;
use Throwable;

class CreateNumbering extends CreateRecord
{
    use HasLegacyLayout;
    use RedirectsToIndex;

    protected static string $resource = NumberingResource::class;

    protected string $view = 'core::filament.admin.resources.numberings.pages.create-numbering';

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
     * @throws Throwable
     */
    protected function handleRecordCreation(array $data): Model
    {
        return app(NumberingService::class)->createNumbering($data);
    }

    protected function afterCreate(): void
    {
        // optional event dispatch / audit log
    }
}
