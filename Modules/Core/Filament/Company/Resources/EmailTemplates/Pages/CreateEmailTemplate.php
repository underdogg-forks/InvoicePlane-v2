<?php

namespace Modules\Core\Filament\Company\Resources\EmailTemplates\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Core\Filament\Company\Resources\EmailTemplates\EmailTemplateResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 email_templates/form (create).
 */
class CreateEmailTemplate extends CreateRecord
{
    use HasLegacyLayout;

    protected static string $resource = EmailTemplateResource::class;

    protected string $view = 'core::filament.company.resources.email-templates.pages.create-email-template';

    /**
     * v1 returned to the template list after saving.
     */
    protected function getRedirectUrl(): string
    {
        return EmailTemplateResource::getUrl('index');
    }
}
