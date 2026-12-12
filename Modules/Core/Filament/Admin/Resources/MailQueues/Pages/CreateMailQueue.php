<?php

namespace Modules\Core\Filament\Admin\Resources\MailQueues\Pages;

use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Modules\Core\Filament\Admin\Concerns\HasHorizontalLegacyForm;
use Modules\Core\Filament\Admin\Concerns\RedirectsToIndex;
use Modules\Core\Filament\Admin\Resources\MailQueues\MailQueueResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

class CreateMailQueue extends CreateRecord
{
    use HasHorizontalLegacyForm;
    use HasLegacyLayout;
    use RedirectsToIndex;

    protected static string $resource = MailQueueResource::class;

    protected string $view = 'core::filament.admin.resources.mail-queues.pages.create-mail-queue';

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
