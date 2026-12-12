<?php

namespace Modules\Core\Filament\Company\Pages\Reports;

use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Modules\Core\Enums\Permission;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Core\Services\LegacyReportService;
use Modules\Core\Support\LegacyFormat;

/**
 * Base of the five ported InvoicePlane v1.7.3 report pages.
 *
 * v1 showed a "Report Options" form (reports/views/*_index.php) and answered the POST with
 * the report (views/reports/*.php) as a PDF. Here "Run Report" keeps the user on the page
 * and renders the same report table below the options, with a Print button.
 */
abstract class AbstractReportPage extends Page
{
    use HasLegacyLayout;

    /**
     * The report pages, in v1 "Reports" menu order — registered by the company panel provider.
     *
     * @var array<int, class-string<self>>
     */
    public const PAGES = [
        InvoiceAging::class,
        PaymentHistory::class,
        SalesByClient::class,
        SalesByYear::class,
        InvoicesPerClient::class,
    ];

    /** v1 "from_date" (Y-m-d). */
    public ?string $from_date = null;

    /** v1 "to_date" (Y-m-d). */
    public ?string $to_date = null;

    /** True once "Run Report" was pressed with valid options. */
    public bool $ran = false;

    protected static bool $shouldRegisterNavigation = false;

    /**
     * The v1 language key of the report's name (headerbar + report title).
     */
    abstract public static function titleKey(): string;

    public static function canAccess(): bool
    {
        return auth()->user()?->can(Permission::PRINT_REPORTS->value) ?? false;
    }

    public function getTitle(): string|Htmlable
    {
        return trans('ip.' . static::titleKey());
    }

    /**
     * v1 "btn_submit" (Run Report).
     */
    public function runReport(): void
    {
        $this->resetErrorBag();
        $this->validate($this->reportRules(), attributes: [
            'from_date' => trans('ip.from_date'),
            'to_date'   => trans('ip.to_date'),
        ]);

        $this->ran = true;
    }

    /**
     * Changing an option invalidates the report that is on screen.
     */
    public function updated(string $property): void
    {
        if ($property !== 'ran') {
            $this->ran = false;
        }
    }

    /**
     * v1 printed the period under the report title: "from - to".
     */
    public function period(): string
    {
        return LegacyFormat::date($this->from_date) . ' - ' . LegacyFormat::date($this->to_date);
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected function reportRules(): array
    {
        return [
            'from_date' => ['nullable', 'date'],
            'to_date'   => ['nullable', 'date', ...(filled($this->from_date) ? ['after_or_equal:from_date'] : [])],
        ];
    }

    protected function reports(): LegacyReportService
    {
        return app(LegacyReportService::class);
    }
}
