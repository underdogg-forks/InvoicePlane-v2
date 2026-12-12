<?php

namespace Modules\Core\Services;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Modules\Clients\Models\Relation;
use Modules\Invoices\Models\Invoice;
use Modules\Payments\Models\Payment;

/**
 * The five InvoicePlane v1.7.3 reports (application/modules/reports/models/Mdl_reports.php)
 * computed from the v2 models.
 *
 * Every query goes through the Eloquent models, so the `BelongsToCompany` global scope
 * keeps the figures inside the current company and soft-deleted invoices are left out.
 *
 * v1 → v2 column mapping: `invoice_date_created` → `invoiced_at`, `invoice_date_due` →
 * `invoice_due_at`, `ip_invoice_amounts.invoice_item_subtotal` → `invoices.invoice_item_subtotal`,
 * `ip_invoice_amounts.invoice_total` → `invoices.invoice_total`, `invoice_balance` →
 * `invoice_total` minus the invoice's payments, `payment_date` → `paid_at`,
 * `client_name` → `relations.company_name`, `client_vat_id` → `relations.vat_number`.
 */
class LegacyReportService
{
    /**
     * v1 Mdl_reports::sales_by_client(): one row per client that has invoices in the period
     * (all invoices when no complete period is given), ordered by client name.
     *
     * @return Collection<int, array{client_id: int, client: string, invoice_count: int, sales: float, sales_with_tax: float}>
     */
    public function salesByClient(?string $fromDate = null, ?string $toDate = null): Collection
    {
        $rows = $this->invoicesBetween($fromDate, $toDate, requireBoth: true)
            ->selectRaw('customer_id, COUNT(*) AS invoice_count, SUM(invoice_item_subtotal) AS sales, SUM(invoice_total) AS sales_with_tax')
            ->groupBy('customer_id')
            ->toBase()
            ->get();

        $names = $this->clientNames($rows->pluck('customer_id')->all());

        return $rows
            ->map(fn (object $row): array => [
                'client_id'      => (int) $row->customer_id,
                'client'         => (string) ($names[$row->customer_id]['name'] ?? ''),
                'invoice_count'  => (int) $row->invoice_count,
                'sales'          => (float) $row->sales,
                'sales_with_tax' => (float) $row->sales_with_tax,
            ])
            ->sortBy('client', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * v1 Mdl_reports::payment_history(): the payments of the period (all payments when no
     * complete period is given), newest first like v1's Mdl_payments default order.
     *
     * @return Collection<int, Payment>
     */
    public function paymentHistory(?string $fromDate = null, ?string $toDate = null): Collection
    {
        $query = Payment::query()->with(['invoice', 'customer']);

        if (filled($fromDate) && filled($toDate)) {
            $query->whereDate('paid_at', '>=', $this->date($fromDate))
                ->whereDate('paid_at', '<=', $this->date($toDate));
        }

        return $query->orderByDesc('paid_at')->orderByDesc('id')->get();
    }

    /**
     * v1 Mdl_reports::invoice_aging(): open balance of the overdue invoices per client, split
     * by how long they are overdue (1-15 days, 16-30 days, more than 30 days).
     *
     * @return Collection<int, array{client_id: int, client: string, range_1: float, range_2: float, range_3: float, total_balance: float}>
     */
    public function invoiceAging(?CarbonInterface $today = null): Collection
    {
        $today = ($today ? Carbon::instance($today) : Carbon::now())->startOfDay();

        $invoices = Invoice::query()
            ->whereNotNull('invoice_due_at')
            ->whereDate('invoice_due_at', '<', $today)
            ->withSum('payments as paid_total', 'payment_amount')
            ->get(['id', 'customer_id', 'invoice_due_at', 'invoice_total']);

        $rows = [];

        foreach ($invoices as $invoice) {
            $balance = (float) $invoice->invoice_total - (float) $invoice->getAttribute('paid_total');
            $days    = (int) $invoice->invoice_due_at->copy()->startOfDay()->diffInDays($today);
            $range   = match (true) {
                $days <= 15 => 'range_1',
                $days <= 30 => 'range_2',
                default     => 'range_3',
            };

            $rows[$invoice->customer_id] ??= ['range_1' => 0.0, 'range_2' => 0.0, 'range_3' => 0.0, 'total_balance' => 0.0];
            $rows[$invoice->customer_id][$range] += $balance;
            $rows[$invoice->customer_id]['total_balance'] += $balance;
        }

        $names = $this->clientNames(array_keys($rows));

        return collect($rows)
            ->map(fn (array $row, int $clientId): array => [
                'client_id' => $clientId,
                'client'    => (string) ($names[$clientId]['name'] ?? ''),
                ...array_map(fn (float $amount): float => round($amount, 2), $row),
            ])
            // v1: HAVING range_1 > 0 OR range_2 > 0 OR range_3 > 0 OR total_balance > 0
            ->filter(fn (array $row): bool => $row['range_1'] > 0 || $row['range_2'] > 0 || $row['range_3'] > 0 || $row['total_balance'] > 0)
            ->sortBy('client', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * v1 Mdl_reports::invoices_per_client(): the invoices of the period grouped per client.
     *
     * @return Collection<int, array{client_id: int, client: string, invoices: Collection<int, Invoice>}>
     */
    public function invoicesPerClient(?string $fromDate = null, ?string $toDate = null): Collection
    {
        $invoices = $this->invoicesBetween($fromDate, $toDate)
            ->orderBy('customer_id')
            ->orderBy('invoiced_at')
            ->orderBy('id')
            ->get(['id', 'customer_id', 'invoice_number', 'invoiced_at', 'invoice_total']);

        $names = $this->clientNames($invoices->pluck('customer_id')->unique()->all());

        return $invoices
            ->groupBy('customer_id')
            ->map(fn (Collection $group, int $clientId): array => [
                'client_id' => $clientId,
                'client'    => (string) ($names[$clientId]['name'] ?? ''),
                'invoices'  => $group->values(),
            ])
            ->values();
    }

    /**
     * v1 Mdl_reports::sales_by_year(): per client the invoiced amount of the period, in total
     * ("annual") and per quarter of every year the period touches.
     *
     * Like v1: an empty date means today; `$withTaxes` switches from the item subtotal to the
     * invoice total; clients are kept when `$minQuantity <= total` (and `total <= $maxQuantity`
     * when a maximum is given).
     *
     * @return Collection<int, array{client_id: int, vat_id: string, name: string, total: float, quarters: array<string, float>}>
     */
    public function salesByYear(?string $fromDate = null, ?string $toDate = null, int|float|string|null $minQuantity = null, int|float|string|null $maxQuantity = null, bool $withTaxes = false): Collection
    {
        $from   = filled($fromDate) ? $this->date($fromDate) : Carbon::today();
        $to     = filled($toDate) ? $this->date($toDate) : Carbon::today();
        $min    = (float) $minQuantity;
        $max    = (float) $maxQuantity;
        $column = $withTaxes ? 'invoice_total' : 'invoice_item_subtotal';

        $invoices = Invoice::query()
            ->whereDate('invoiced_at', '>=', $from)
            ->whereDate('invoiced_at', '<=', $to)
            ->get(['id', 'customer_id', 'invoiced_at', $column]);

        $names = $this->clientNames($invoices->pluck('customer_id')->unique()->all());

        // v1 prints every quarter of every year between the two dates, also the empty ones.
        $emptyQuarters = [];
        for ($year = $from->year; $year <= $to->year; $year++) {
            foreach ([1, 2, 3, 4] as $quarter) {
                $emptyQuarters['Q' . $quarter . '/' . $year] = 0.0;
            }
        }

        return $invoices
            ->groupBy('customer_id')
            ->map(function (Collection $group, int $clientId) use ($names, $emptyQuarters, $column): array {
                $quarters = $emptyQuarters;

                foreach ($group as $invoice) {
                    $key = 'Q' . $invoice->invoiced_at->quarter . '/' . $invoice->invoiced_at->year;
                    $quarters[$key] = ($quarters[$key] ?? 0.0) + (float) $invoice->getAttribute($column);
                }

                return [
                    'client_id' => $clientId,
                    'vat_id'    => (string) ($names[$clientId]['vat_number'] ?? ''),
                    'name'      => (string) ($names[$clientId]['name'] ?? ''),
                    'total'     => round((float) $group->sum(fn (Invoice $invoice): float => (float) $invoice->getAttribute($column)), 2),
                    'quarters'  => array_map(fn (float $amount): float => round($amount, 2), $quarters),
                ];
            })
            ->filter(fn (array $row): bool => $row['total'] >= $min && ($max <= 0 || $row['total'] <= $max))
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * Invoices whose invoice date lies in the period. With `$requireBoth` the period only
     * applies when both dates are given (v1 sales_by_client behaviour).
     *
     * @return Builder<Invoice>
     */
    protected function invoicesBetween(?string $fromDate, ?string $toDate, bool $requireBoth = false): Builder
    {
        $query = Invoice::query();

        if ($requireBoth && ! (filled($fromDate) && filled($toDate))) {
            return $query;
        }

        if (filled($fromDate)) {
            $query->whereDate('invoiced_at', '>=', $this->date($fromDate));
        }

        if (filled($toDate)) {
            $query->whereDate('invoiced_at', '<=', $this->date($toDate));
        }

        return $query;
    }

    /**
     * Display name + VAT number of the given clients (soft-deleted clients included: their
     * invoices still count, exactly like v1 where clients were never soft-deleted).
     *
     * @param array<int, int|string> $ids
     *
     * @return array<int, array{name: string, vat_number: string|null}>
     */
    protected function clientNames(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        return Relation::withTrashed()
            ->whereIn('id', $ids)
            ->get(['id', 'company_name', 'trading_name', 'vat_number'])
            ->mapWithKeys(fn (Relation $relation): array => [
                $relation->id => [
                    'name'       => (string) ($relation->company_name ?: $relation->trading_name),
                    'vat_number' => $relation->vat_number,
                ],
            ])
            ->all();
    }

    protected function date(string $date): Carbon
    {
        return Carbon::parse($date)->startOfDay();
    }
}
