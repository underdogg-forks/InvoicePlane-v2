<?php

namespace Modules\Core\Filament\Admin\Resources\TaxRates\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Filament\Admin\Concerns\HasHorizontalLegacyForm;
use Modules\Core\Filament\Admin\Concerns\RedirectsToIndex;
use Modules\Core\Filament\Admin\Resources\TaxRates\TaxRateResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Core\Services\TaxRateService;

class CreateTaxRate extends CreateRecord
{
    use HasHorizontalLegacyForm;
    use HasLegacyLayout;
    use RedirectsToIndex;

    protected static string $resource = TaxRateResource::class;

    protected string $view = 'core::filament.admin.resources.tax-rates.pages.create-tax-rate';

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

    protected function handleRecordCreation(array $data): Model
    {
        return app(TaxRateService::class)->createTaxRate($data);
    }
}
