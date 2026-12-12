<?php

namespace Modules\Core\Filament\Company\Resources\EmailTemplates\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Company\Resources\EmailTemplates\EmailTemplateResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 email_templates/index: headerbar with "New" + pager above the striped template table.
 */
class ListEmailTemplates extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = EmailTemplateResource::class;

    protected string $view = 'core::filament.company.resources.email-templates.pages.list-email-templates';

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
