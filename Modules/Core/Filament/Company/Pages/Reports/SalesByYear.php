<?php

namespace Modules\Core\Filament\Company\Pages\Reports;

use Filament\Panel;
use Illuminate\Support\Collection;
use Modules\Core\Support\LegacyFormat;

/**
 * v1 reports/sales_by_year ("Sales by Date"): invoiced amount per client, per year and quarter.
 */
class SalesByYear extends AbstractReportPage
{
    /** v1 "minQuantity". */
    public ?string $minQuantity = null;

    /** v1 "maxQuantity". */
    public ?string $maxQuantity = null;

    /** v1 "checkboxTax" (values with taxes). */
    public bool $checkboxTax = false;

    protected string $view = 'core::filament.company.pages.reports.sales-by-year';

    public static function titleKey(): string
    {
        return 'sales_by_date';
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return 'reports/sales-by-year';
    }

    /**
     * @return Collection<int, array{client_id: int, vat_id: string, name: string, total: float, quarters: array<string, float>}>
     */
    public function results(): Collection
    {
        return $this->reports()->salesByYear($this->from_date, $this->to_date, $this->minQuantity, $this->maxQuantity, $this->checkboxTax);
    }

    /**
     * v1 treated an empty date as "today".
     */
    public function period(): string
    {
        return LegacyFormat::date($this->from_date ?: now()) . ' - ' . LegacyFormat::date($this->to_date ?: now());
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected function reportRules(): array
    {
        return [
            ...parent::reportRules(),
            'minQuantity' => ['nullable', 'numeric', 'min:0'],
            'maxQuantity' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
