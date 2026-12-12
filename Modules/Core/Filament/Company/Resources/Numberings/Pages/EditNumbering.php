<?php

namespace Modules\Core\Filament\Company\Resources\Numberings\Pages;

use Filament\Resources\Pages\EditRecord;
use Modules\Core\Filament\Company\Resources\Numberings\NumberingResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 invoice_groups/form (edit).
 */
class EditNumbering extends EditRecord
{
    use HasLegacyLayout;

    protected static string $resource = NumberingResource::class;

    protected static ?string $title = 'Edit Numbering Scheme';

    protected string $view = 'core::filament.company.resources.numberings.pages.edit-numbering';

    /**
     * Prevent changing company_id via form manipulation.
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Ensure company_id remains unchanged
        unset($data['company_id']);

        return $data;
    }

    /**
     * v1 returned to the invoice group list after saving.
     */
    protected function getRedirectUrl(): ?string
    {
        return NumberingResource::getUrl('index');
    }
}
