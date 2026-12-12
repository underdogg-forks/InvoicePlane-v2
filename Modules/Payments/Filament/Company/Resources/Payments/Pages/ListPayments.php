<?php

namespace Modules\Payments\Filament\Company\Resources\Payments\Pages;

use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Payments\Filament\Company\Resources\Payments\PaymentResource;

/**
 * v1 payments/index: headerbar with "New" and the pager above the striped table.
 */
class ListPayments extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = PaymentResource::class;

    protected string $view = 'payments::filament.company.resources.payments.pages.list-payments';

    /**
     * The v1 headerbar links straight to the create page; no modal create action.
     *
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
