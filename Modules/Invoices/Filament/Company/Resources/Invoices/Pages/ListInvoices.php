<?php

namespace Modules\Invoices\Filament\Company\Resources\Invoices\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Invoices\Enums\InvoiceStatus;
use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;

/**
 * v1 invoices/index: headerbar with "New", pager and the
 * All / Draft / Sent / Viewed / Paid / Overdue switch, above the striped invoice table.
 */
class ListInvoices extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = InvoiceResource::class;

    protected string $view = 'invoices::filament.company.resources.invoices.pages.list-invoices';

    /**
     * v1 "invoices/status/{all|draft|sent|viewed|paid|overdue}" — implemented as Filament list
     * tabs so the choice composes with the table's search, sort, filters and pagination.
     * v2's extra PARTIALLY_PAID status has no v1 button; those invoices are listed under "All".
     *
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        $byStatus = fn (InvoiceStatus $status) => fn (Builder $query) => $query->where('invoice_status', $status->value);

        return [
            'all'     => Tab::make(trans('ip.all')),
            'draft'   => Tab::make(trans('ip.draft'))->modifyQueryUsing($byStatus(InvoiceStatus::DRAFT)),
            'sent'    => Tab::make(trans('ip.sent'))->modifyQueryUsing($byStatus(InvoiceStatus::SENT)),
            'viewed'  => Tab::make(trans('ip.viewed'))->modifyQueryUsing($byStatus(InvoiceStatus::VIEWED)),
            'paid'    => Tab::make(trans('ip.paid'))->modifyQueryUsing($byStatus(InvoiceStatus::PAID)),
            'overdue' => Tab::make(trans('ip.overdue'))->modifyQueryUsing($byStatus(InvoiceStatus::OVERDUE)),
        ];
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return 'all';
    }

    /**
     * The v1 headerbar "New" button links straight to the create page; no modal create action.
     *
     * @return array<\Filament\Actions\Action>
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
