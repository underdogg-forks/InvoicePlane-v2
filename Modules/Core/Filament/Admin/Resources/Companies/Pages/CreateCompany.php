<?php

namespace Modules\Core\Filament\Admin\Resources\Companies\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Filament\Admin\Concerns\HasHorizontalLegacyForm;
use Modules\Core\Filament\Admin\Concerns\RedirectsToIndex;
use Modules\Core\Filament\Admin\Resources\Companies\CompanyResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Core\Services\CompanyService;

class CreateCompany extends CreateRecord
{
    use HasHorizontalLegacyForm;
    use HasLegacyLayout;
    use RedirectsToIndex;

    protected static string $resource = CompanyResource::class;

    protected string $view = 'core::filament.admin.resources.companies.pages.create-company';

    protected function handleRecordCreation(array $data): Model
    {
        return app(CompanyService::class)->createCompany($data);
    }
}
