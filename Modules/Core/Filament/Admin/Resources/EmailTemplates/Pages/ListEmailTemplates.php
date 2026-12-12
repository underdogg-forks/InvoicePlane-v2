<?php

namespace Modules\Core\Filament\Admin\Resources\EmailTemplates\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Admin\Resources\EmailTemplates\EmailTemplateResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 index layout: headerbar with "New" + pager above the striped table.
 */
class ListEmailTemplates extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = EmailTemplateResource::class;

    protected string $view = 'core::filament.admin.resources.email-templates.pages.list-email-templates';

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
