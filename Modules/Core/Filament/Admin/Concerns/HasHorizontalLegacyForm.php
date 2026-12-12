<?php

namespace Modules\Core\Filament\Admin\Concerns;

use Filament\Schemas\Schema;

/**
 * v1 ".form-horizontal" forms (e.g. tax_rates/views/form.php) put the label left of the
 * input. For CreateRecord / EditRecord pages: same resource schema, inline labels.
 */
trait HasHorizontalLegacyForm
{
    public function form(Schema $schema): Schema
    {
        return parent::form($schema)->inlineLabel();
    }
}
