<?php

namespace Modules\Core\Filament\Company\Resources\Numberings\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Company\Resources\Numberings\NumberingResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 invoice_groups/index (v2 "Numbering" = v1 "invoice group").
 */
class ListNumberings extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = NumberingResource::class;

    protected static ?string $title = 'Numbering Schemes';

    protected string $view = 'core::filament.company.resources.numberings.pages.list-numberings';
}
