<?php

namespace Modules\Core\Filament\Company\Pages\Reports;

use Filament\Panel;
use Illuminate\Support\Collection;

/**
 * v1 reports/sales_by_client: invoice count and sales (without / with tax) per client.
 */
class SalesByClient extends AbstractReportPage
{
    protected string $view = 'core::filament.company.pages.reports.sales-by-client';

    public static function titleKey(): string
    {
        return 'sales_by_client';
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return 'reports/sales-by-client';
    }

    /**
     * @return Collection<int, array{client_id: int, client: string, invoice_count: int, sales: float, sales_with_tax: float}>
     */
    public function results(): Collection
    {
        return $this->reports()->salesByClient($this->from_date, $this->to_date);
    }
}
