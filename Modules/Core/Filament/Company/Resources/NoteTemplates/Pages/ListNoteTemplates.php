<?php

namespace Modules\Core\Filament\Company\Resources\NoteTemplates\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Company\Resources\NoteTemplates\NoteTemplateResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v2-only resource in the v1 index layout (modelled on v1 email_templates/index).
 */
class ListNoteTemplates extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = NoteTemplateResource::class;

    protected string $view = 'core::filament.company.resources.note-templates.pages.list-note-templates';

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
