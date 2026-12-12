<?php

namespace Modules\Core\Filament\Company\Pages\Reports;

use Filament\Panel;
use Illuminate\Support\Collection;

/**
 * v1 reports/payment_history: payments of a period.
 */
class PaymentHistory extends AbstractReportPage
{
    protected string $view = 'core::filament.company.pages.reports.payment-history';

    public static function titleKey(): string
    {
        return 'payment_history';
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return 'reports/payment-history';
    }

    /**
     * @return Collection<int, \Modules\Payments\Models\Payment>
     */
    public function results(): Collection
    {
        return $this->reports()->paymentHistory($this->from_date, $this->to_date);
    }
}
