<?php

namespace Modules\Core\Filament\Admin\Resources\MerchantClients\Pages;

use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Modules\Core\Filament\Admin\Concerns\HasHorizontalLegacyForm;
use Modules\Core\Filament\Admin\Concerns\RedirectsToIndex;
use Modules\Core\Filament\Admin\Resources\MerchantClients\MerchantClientResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

class CreateMerchantClient extends CreateRecord
{
    use HasHorizontalLegacyForm;
    use HasLegacyLayout;
    use RedirectsToIndex;

    protected static string $resource = MerchantClientResource::class;

    protected string $view = 'core::filament.admin.resources.merchant-clients.pages.create-merchant-client';

    /**
     * Creating these records by hand is not implemented (as it was not in the former modal).
     */
    public function create(bool $another = false): void
    {
        Notification::make()
            ->title(trans('ip.not_yet_implemented'))
            ->warning()
            ->send();
    }
}
