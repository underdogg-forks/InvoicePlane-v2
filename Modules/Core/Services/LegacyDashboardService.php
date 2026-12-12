<?php

namespace Modules\Core\Services;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Modules\Invoices\Enums\InvoiceStatus;
use Modules\Invoices\Models\Invoice;
use Modules\Projects\Models\Project;
use Modules\Projects\Models\Task;
use Modules\Quotes\Enums\QuoteStatus;
use Modules\Quotes\Models\Quote;

/**
 * Figures of the InvoicePlane v1.7.3 dashboard (application/modules/dashboard/controllers/Dashboard.php)
 * computed from the v2 models. All queries run through the company-scoped Eloquent models.
 */
class LegacyDashboardService
{
    /** v1 `quote_overview_period` / `invoice_overview_period` values (v1 default: this-month). */
    public const PERIODS = ['this-month', 'last-month', 'this-quarter', 'last-quarter', 'this-year', 'last-year'];

    public const DEFAULT_PERIOD = 'this-month';

    /** v1 dashboard lists: `limit(10)`. */
    public const LIST_LIMIT = 10;

    public static function normalizePeriod(?string $period): string
    {
        return in_array($period, self::PERIODS, true) ? $period : self::DEFAULT_PERIOD;
    }

    /**
     * v1 Mdl_quote_amounts::get_status_totals(): quote total per status for the period.
     *
     * @return array<string, array{status: string, label: string, sum_total: float, num_total: int}>
     */
    public function quoteStatusTotals(?string $period = null): array
    {
        [$from, $to] = $this->periodRange($period);

        $rows = Quote::query()
            ->whereDate('quoted_at', '>=', $from)
            ->whereDate('quoted_at', '<=', $to)
            ->selectRaw('quote_status, SUM(quote_total) AS sum_total, COUNT(*) AS num_total')
            ->groupBy('quote_status')
            ->toBase()
            ->get()
            ->keyBy('quote_status');

        $totals = [];

        foreach (QuoteStatus::cases() as $status) {
            $totals[$status->value] = [
                'status'    => $status->value,
                'label'     => $status->label(),
                'sum_total' => round((float) ($rows[$status->value]->sum_total ?? 0), 2),
                'num_total' => (int) ($rows[$status->value]->num_total ?? 0),
            ];
        }

        return $totals;
    }

    /**
     * v1 Mdl_invoice_amounts::get_status_totals(): per status the open balance of the period's
     * invoices — except for "paid", which shows the amount paid.
     *
     * @return array<string, array{status: string, label: string, sum_total: float, num_total: int}>
     */
    public function invoiceStatusTotals(?string $period = null): array
    {
        [$from, $to] = $this->periodRange($period);

        $invoices = Invoice::query()
            ->whereDate('invoiced_at', '>=', $from)
            ->whereDate('invoiced_at', '<=', $to)
            ->withSum('payments as paid_total', 'payment_amount')
            ->get(['id', 'invoice_status', 'invoice_total']);

        $totals = [];

        foreach (InvoiceStatus::cases() as $status) {
            $totals[$status->value] = [
                'status'    => $status->value,
                'label'     => $status->label(),
                'sum_total' => 0.0,
                'num_total' => 0,
            ];
        }

        foreach ($invoices as $invoice) {
            $status = $invoice->invoice_status instanceof InvoiceStatus ? $invoice->invoice_status : null;

            if ($status === null) {
                continue;
            }

            $paid = (float) $invoice->getAttribute('paid_total');

            $totals[$status->value]['sum_total'] += $status === InvoiceStatus::PAID
                ? $paid
                : (float) $invoice->invoice_total - $paid;
            $totals[$status->value]['num_total']++;
        }

        foreach ($totals as $key => $total) {
            $totals[$key]['sum_total'] = round($total['sum_total'], 2);
        }

        return $totals;
    }

    /**
     * v1 Mdl_invoices::is_overdue(): not draft, not paid, due date in the past.
     *
     * @return Builder<Invoice>
     */
    public function overdueInvoicesQuery(?CarbonInterface $today = null): Builder
    {
        $today = ($today ? Carbon::instance($today) : Carbon::now())->startOfDay();

        return Invoice::query()
            ->whereNotIn('invoice_status', [InvoiceStatus::DRAFT->value, InvoiceStatus::PAID->value])
            ->whereNotNull('invoice_due_at')
            ->whereDate('invoice_due_at', '<', $today);
    }

    public function overdueInvoicesCount(): int
    {
        return $this->overdueInvoicesQuery()->count();
    }

    /**
     * Sum of the open balances (invoice total minus payments) of the overdue invoices.
     */
    public function overdueInvoicesTotal(): float
    {
        $total = $this->overdueInvoicesQuery()
            ->withSum('payments as paid_total', 'payment_amount')
            ->get(['id', 'invoice_total'])
            ->sum(fn (Invoice $invoice): float => (float) $invoice->invoice_total - (float) $invoice->getAttribute('paid_total'));

        return round((float) $total, 2);
    }

    /**
     * @return Collection<int, Quote>
     */
    public function recentQuotes(): Collection
    {
        return Quote::query()->with('prospect')->orderByDesc('id')->limit(self::LIST_LIMIT)->get();
    }

    /**
     * @return Collection<int, Invoice>
     */
    public function recentInvoices(): Collection
    {
        return Invoice::query()
            ->with('customer')
            ->withSum('payments as paid_total', 'payment_amount')
            ->orderByDesc('id')
            ->limit(self::LIST_LIMIT)
            ->get();
    }

    /**
     * @return Collection<int, Project>
     */
    public function latestProjects(): Collection
    {
        return Project::query()->with('customer')->orderByDesc('id')->limit(self::LIST_LIMIT)->get();
    }

    /**
     * @return Collection<int, Task>
     */
    public function latestTasks(): Collection
    {
        return Task::query()->with('project')->orderByDesc('id')->limit(self::LIST_LIMIT)->get();
    }

    /**
     * First and last day of a v1 overview period.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    public function periodRange(?string $period = null): array
    {
        $now = Carbon::now();

        return match (self::normalizePeriod($period)) {
            'last-month'   => [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()],
            'this-quarter' => [$now->copy()->startOfQuarter(), $now->copy()->endOfQuarter()],
            'last-quarter' => [$now->copy()->subQuarterNoOverflow()->startOfQuarter(), $now->copy()->subQuarterNoOverflow()->endOfQuarter()],
            'this-year'    => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            'last-year'    => [$now->copy()->subYearNoOverflow()->startOfYear(), $now->copy()->subYearNoOverflow()->endOfYear()],
            default        => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
        };
    }
}
