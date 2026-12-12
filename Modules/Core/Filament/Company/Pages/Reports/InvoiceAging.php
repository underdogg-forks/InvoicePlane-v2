<?php

namespace Modules\Core\Filament\Company\Pages\Reports;

use Filament\Panel;
use Illuminate\Support\Collection;

/**
 * v1 reports/invoice_aging: no options, open balance of overdue invoices per client.
 */
class InvoiceAging extends AbstractReportPage
{
    protected string $view = 'core::filament.company.pages.reports.invoice-aging';

    public static function titleKey(): string
    {
        return 'invoice_aging';
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return 'reports/invoice-aging';
    }

    /**
     * @return Collection<int, array{client_id: int, client: string, range_1: float, range_2: float, range_3: float, total_balance: float}>
     */
    public function results(): Collection
    {
        return $this->reports()->invoiceAging();
    }
}
