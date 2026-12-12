<?php

namespace Modules\Core\Filament\Admin\Resources\Users\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Admin\Resources\Users\UserResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 index layout: headerbar with "New" + pager above the striped table.
 */
class ListUsers extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = UserResource::class;

    protected string $view = 'core::filament.admin.resources.users.pages.list-users';

    /**
     * The v1 headerbar links straight to the create page; no modal create action.
     *
     * @return array<\Filament\Actions\Action>
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
