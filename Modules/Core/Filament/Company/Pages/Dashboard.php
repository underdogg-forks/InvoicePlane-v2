<?php

namespace Modules\Core\Filament\Company\Pages;

use Filament\Pages\Page;
use Filament\Panel;
use Illuminate\Contracts\Support\Htmlable;
use Modules\Core\Enums\Permission;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Core\Models\Setting;
use Modules\Core\Services\LegacyDashboardService;
use Throwable;

/**
 * v1 dashboard/index: quick actions, quote / invoice overview (status totals of a period),
 * overdue invoices, recent quotes / invoices, projects and tasks.
 *
 * The figures come from LegacyDashboardService; every panel is only shown to users who may
 * view the underlying records.
 */
class Dashboard extends Page
{
    use HasLegacyLayout;

    /** v1 settings that choose the period of the two overview panels (company setting keys). */
    public const SETTING_QUOTE_OVERVIEW_PERIOD = 'quote_overview_period';

    public const SETTING_INVOICE_OVERVIEW_PERIOD = 'invoice_overview_period';

    protected string $view = 'core::filament.company.pages.dashboard';

    public static function getSlug(?Panel $panel = null): string
    {
        return 'dashboard';
    }

    public function getTitle(): string|Htmlable
    {
        return trans('ip.dashboard');
    }

    /**
     * The v1 layout renders its own tables; the Filament "Recent …" widgets are not shown.
     *
     * @return array<class-string>
     */
    public function getHeaderWidgets(): array
    {
        return [];
    }

    public function quoteOverviewPeriod(): string
    {
        return $this->periodSetting(self::SETTING_QUOTE_OVERVIEW_PERIOD);
    }

    public function invoiceOverviewPeriod(): string
    {
        return $this->periodSetting(self::SETTING_INVOICE_OVERVIEW_PERIOD);
    }

    /**
     * Whether the signed-in user holds the given permission (panels hide otherwise).
     */
    public function allows(Permission $permission): bool
    {
        return auth()->user()?->can($permission->value) ?? false;
    }

    /**
     * URL of a resource page of the current panel, or null when the resource / page is not
     * available — the Blade then prints plain text instead of a link.
     *
     * @param array<string, mixed> $parameters
     */
    public function resourceUrl(string $resource, string $page = 'index', array $parameters = []): ?string
    {
        try {
            if ( ! class_exists($resource) || ! in_array($resource, filament()->getResources(), true) || ! $resource::hasPage($page)) {
                return null;
            }

            return $resource::getUrl($page, $parameters);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $service = app(LegacyDashboardService::class);

        $canQuotes   = $this->allows(Permission::VIEW_QUOTES);
        $canInvoices = $this->allows(Permission::VIEW_INVOICES);
        $canProjects = $this->allows(Permission::VIEW_PROJECTS);
        $canTasks    = $this->allows(Permission::VIEW_TASKS);

        return [
            'canQuotes'           => $canQuotes,
            'canInvoices'         => $canInvoices,
            'canProjects'         => $canProjects,
            'canTasks'            => $canTasks,
            'quoteStatusPeriod'   => str_replace('-', '_', $this->quoteOverviewPeriod()),
            'invoiceStatusPeriod' => str_replace('-', '_', $this->invoiceOverviewPeriod()),
            'quoteStatusTotals'   => $canQuotes ? $service->quoteStatusTotals($this->quoteOverviewPeriod()) : [],
            'invoiceStatusTotals' => $canInvoices ? $service->invoiceStatusTotals($this->invoiceOverviewPeriod()) : [],
            'overdueCount'        => $canInvoices ? $service->overdueInvoicesCount() : 0,
            'overdueTotal'        => $canInvoices ? $service->overdueInvoicesTotal() : 0.0,
            'quotes'              => $canQuotes ? $service->recentQuotes() : collect(),
            'invoices'            => $canInvoices ? $service->recentInvoices() : collect(),
            'projects'            => $canProjects ? $service->latestProjects() : collect(),
            'tasks'               => $canTasks ? $service->latestTasks() : collect(),
        ];
    }

    protected function periodSetting(string $key): string
    {
        $companyId = filament()->getTenant()?->getKey() ?? session('current_company_id');

        $value = $companyId ? Setting::getForCompany((int) $companyId, $key) : null;

        return LegacyDashboardService::normalizePeriod(is_string($value) ? $value : null);
    }
}
