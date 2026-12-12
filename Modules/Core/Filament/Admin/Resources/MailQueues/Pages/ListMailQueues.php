<?php

namespace Modules\Core\Filament\Admin\Resources\MailQueues\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Admin\Resources\MailQueues\MailQueueResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 index layout: headerbar with "New" + pager above the striped table.
 */
class ListMailQueues extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = MailQueueResource::class;

    protected string $view = 'core::filament.admin.resources.mail-queues.pages.list-mail-queues';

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
