<?php

namespace Modules\Core\Filament\Company\Resources\EmailTemplates\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Modules\Core\Filament\Company\Resources\EmailTemplates\EmailTemplateResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 email_templates/form (edit).
 */
class EditEmailTemplate extends EditRecord
{
    use HasLegacyLayout;

    protected static string $resource = EmailTemplateResource::class;

    protected string $view = 'core::filament.company.resources.email-templates.pages.edit-email-template';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * v1 returned to the template list after saving.
     */
    protected function getRedirectUrl(): ?string
    {
        return EmailTemplateResource::getUrl('index');
    }
}
