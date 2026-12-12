<?php

namespace Modules\Core\Filament\Company\Resources\NoteTemplates\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Filament\Company\Resources\NoteTemplates\NoteTemplateResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Core\Services\NoteTemplateService;

/**
 * v2-only resource in the v1 form layout (modelled on v1 email_templates/form), create.
 */
class CreateNoteTemplate extends CreateRecord
{
    use HasLegacyLayout;

    protected static string $resource = NoteTemplateResource::class;

    protected string $view = 'core::filament.company.resources.note-templates.pages.create-note-template';

    protected function handleRecordCreation(array $data): Model
    {
        return app(NoteTemplateService::class)->createNoteTemplate($data);
    }

    /**
     * v1 forms return to the list after saving.
     */
    protected function getRedirectUrl(): string
    {
        return NoteTemplateResource::getUrl('index');
    }
}
