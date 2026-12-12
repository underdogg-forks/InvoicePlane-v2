<?php

namespace Modules\Core\Filament\Admin\Resources\MerchantClients\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Admin\Resources\MerchantClients\MerchantClientResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 index layout: headerbar with "New" + pager above the striped table.
 */
class ListMerchantClients extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = MerchantClientResource::class;

    protected string $view = 'core::filament.admin.resources.merchant-clients.pages.list-merchant-clients';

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
