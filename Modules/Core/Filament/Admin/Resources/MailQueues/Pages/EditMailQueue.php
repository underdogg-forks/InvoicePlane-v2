<?php

namespace Modules\Core\Filament\Admin\Resources\MailQueues\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Modules\Core\Filament\Admin\Concerns\HasHorizontalLegacyForm;
use Modules\Core\Filament\Admin\Concerns\RedirectsToIndex;
use Modules\Core\Filament\Admin\Resources\MailQueues\MailQueueResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

class EditMailQueue extends EditRecord
{
    use HasHorizontalLegacyForm;
    use HasLegacyLayout;
    use RedirectsToIndex;

    protected static string $resource = MailQueueResource::class;

    protected string $view = 'core::filament.admin.resources.mail-queues.pages.edit-mail-queue';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
