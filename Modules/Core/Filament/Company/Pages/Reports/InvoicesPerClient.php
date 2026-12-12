<?php

namespace Modules\Core\Filament\Company\Pages\Reports;

use Filament\Panel;
use Illuminate\Support\Collection;

/**
 * v1 reports/invoices_per_client: the invoices of a period listed per client.
 */
class InvoicesPerClient extends AbstractReportPage
{
    protected string $view = 'core::filament.company.pages.reports.invoices-per-client';

    public static function titleKey(): string
    {
        return 'invoices_per_client';
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return 'reports/invoices-per-client';
    }

    /**
     * @return Collection<int, array{client_id: int, client: string, invoices: Collection<int, \Modules\Invoices\Models\Invoice>}>
     */
    public function results(): Collection
    {
        return $this->reports()->invoicesPerClient($this->from_date, $this->to_date);
    }

    /**
     * v1 required both dates for this report (it queried the given period only).
     *
     * @return array<string, array<int, string>>
     */
    protected function reportRules(): array
    {
        return [
            'from_date' => ['required', 'date'],
            'to_date'   => ['required', 'date', 'after_or_equal:from_date'],
        ];
    }
}
