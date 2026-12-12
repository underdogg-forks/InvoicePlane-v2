<?php

namespace Modules\Core\Filament\Admin\Resources\Users\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Filament\Admin\Concerns\RedirectsToIndex;
use Modules\Core\Filament\Admin\Resources\Users\UserResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Core\Services\UserService;

class CreateUser extends CreateRecord
{
    use HasLegacyLayout;
    use RedirectsToIndex;

    protected static string $resource = UserResource::class;

    protected string $view = 'core::filament.admin.resources.users.pages.create-user';

    protected function handleRecordCreation(array $data): Model
    {
        return app(UserService::class)->createUser($data);
    }
}
