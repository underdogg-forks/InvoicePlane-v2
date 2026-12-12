<?php

namespace Modules\Core\Support;

use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Resources\Resource;
use Throwable;

/**
 * Builds the InvoicePlane v1.7.3 menu structure (navbar dropdowns, settings
 * dropdown, icon sidebar) out of whatever the current Filament panel has
 * registered.
 *
 * Entries are declared with v1's labels/order; an entry is dropped when its
 * target resource/page is not registered in the current panel or the user
 * may not access it — so the same menu works in every panel and for every role.
 */
class LegacyMenu
{
    /**
     * v1 navbar: Dashboard link + one dropdown per module.
     *
     * @return array<int, array{label: string, icon: string, url?: string, items?: array<int, array{label?: string, url?: string, divider?: bool}>}>
     */
    public static function navbar(): array
    {
        $groups = [
            ['label' => trans('ip.clients'), 'icon' => 'users', 'items' => [
                self::resource('Modules\Clients\Filament\Company\Resources\Relations\RelationResource', 'create', trans('ip.add_client')),
                self::resource('Modules\Clients\Filament\Company\Resources\Relations\RelationResource', 'index', trans('ip.view_clients')),
                self::resource('Modules\Clients\Filament\Company\Resources\Contacts\ContactResource', 'index', trans('ip.contacts')),
            ]],
            ['label' => trans('ip.quotes'), 'icon' => 'file', 'items' => [
                self::resource('Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource', 'create', trans('ip.create_quote')),
                self::resource('Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource', 'index', trans('ip.view_quotes')),
            ]],
            ['label' => trans('ip.invoices'), 'icon' => 'file-text', 'items' => [
                self::resource('Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource', 'create', trans('ip.create_invoice')),
                self::resource('Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource', 'index', trans('ip.view_invoices')),
                self::resource('Modules\Invoices\Filament\Company\Resources\RecurringInvoices\RecurringInvoiceResource', 'index', trans('ip.view_recurring_invoices')),
            ]],
            ['label' => trans('ip.payments'), 'icon' => 'credit-card', 'items' => [
                self::resource('Modules\Payments\Filament\Company\Resources\Payments\PaymentResource', 'create', trans('ip.enter_payment')),
                self::resource('Modules\Payments\Filament\Company\Resources\Payments\PaymentResource', 'index', trans('ip.view_payments')),
                self::page('Modules\Payments\Filament\Company\Pages\OnlineLogs', trans('ip.view_payment_logs')),
            ]],
            ['label' => trans('ip.products'), 'icon' => 'database', 'items' => [
                self::resource('Modules\Products\Filament\Company\Resources\Products\ProductResource', 'create', trans('ip.create_product')),
                self::resource('Modules\Products\Filament\Company\Resources\Products\ProductResource', 'index', trans('ip.view_products')),
                self::resource('Modules\Products\Filament\Company\Resources\ProductCategories\ProductCategoryResource', 'index', trans('ip.view_product_families')),
                self::resource('Modules\Products\Filament\Company\Resources\ProductUnits\ProductUnitResource', 'index', trans('ip.view_product_units')),
            ]],
            ['label' => trans('ip.tasks'), 'icon' => 'check-square-o', 'items' => [
                self::resource('Modules\Projects\Filament\Company\Resources\Tasks\TaskResource', 'create', trans('ip.create_task')),
                self::resource('Modules\Projects\Filament\Company\Resources\Tasks\TaskResource', 'index', trans('ip.view_tasks')),
                ['divider' => true],
                self::resource('Modules\Projects\Filament\Company\Resources\Projects\ProjectResource', 'create', trans('ip.create_project')),
                self::resource('Modules\Projects\Filament\Company\Resources\Projects\ProjectResource', 'index', trans('ip.view_projects')),
            ]],
            ['label' => trans('ip.expenses'), 'icon' => 'money', 'items' => [
                self::resource('Modules\Expenses\Filament\Company\Resources\Expenses\ExpenseResource', 'create', trans('ip.create_expense')),
                self::resource('Modules\Expenses\Filament\Company\Resources\Expenses\ExpenseResource', 'index', trans('ip.view_expenses')),
                self::resource('Modules\Expenses\Filament\Company\Resources\ExpenseCategories\ExpenseCategoryResource', 'index', trans('ip.expense_categories')),
            ]],
            ['label' => trans('ip.reports'), 'icon' => 'bar-chart', 'items' => [
                self::page('Modules\Core\Filament\Company\Pages\Reports\InvoiceAging', trans('ip.invoice_aging')),
                self::page('Modules\Core\Filament\Company\Pages\Reports\PaymentHistory', trans('ip.payment_history')),
                self::page('Modules\Core\Filament\Company\Pages\Reports\SalesByClient', trans('ip.sales_by_client')),
                self::page('Modules\Core\Filament\Company\Pages\Reports\SalesByYear', trans('ip.sales_by_date')),
                self::page('Modules\Core\Filament\Company\Pages\Reports\InvoicesPerClient', trans('ip.invoices_per_client')),
            ]],
            // Admin panel modules (only resolve inside the admin panel).
            ['label' => trans('ip.companies'), 'icon' => 'building', 'items' => [
                self::resource('Modules\Core\Filament\Admin\Resources\Companies\CompanyResource', 'create', trans('ip.create_company')),
                self::resource('Modules\Core\Filament\Admin\Resources\Companies\CompanyResource', 'index', trans('ip.companies')),
            ]],
        ];

        $menu = [];

        if ($dashboard = self::dashboardUrl()) {
            $menu[] = ['label' => trans('ip.dashboard'), 'icon' => 'dashboard', 'url' => $dashboard];
        }

        foreach ($groups as $group) {
            $items = self::clean($group['items']);

            if ($items !== []) {
                $menu[] = ['label' => $group['label'], 'icon' => $group['icon'], 'items' => $items];
            }
        }

        return $menu;
    }

    /**
     * v1 "cogs" settings dropdown on the right of the navbar.
     *
     * @return array<int, array{label?: string, url?: string, divider?: bool}>
     */
    public static function settings(): array
    {
        return self::clean([
            self::page('Modules\Core\Filament\Company\Pages\CustomFields', trans('ip.custom_fields')),
            self::resource('Modules\Core\Filament\Company\Resources\EmailTemplates\EmailTemplateResource', 'index', trans('ip.email_templates')),
            self::resource('Modules\Core\Filament\Admin\Resources\EmailTemplates\EmailTemplateResource', 'index', trans('ip.email_templates')),
            self::resource('Modules\Core\Filament\Company\Resources\Numberings\NumberingResource', 'index', trans('ip.invoice_groups')),
            self::resource('Modules\Core\Filament\Admin\Resources\Numberings\NumberingResource', 'index', trans('ip.invoice_groups')),
            self::resource('Modules\Core\Filament\Company\Resources\NoteTemplates\NoteTemplateResource', 'index', trans('ip.note_templates')),
            self::resource('Modules\Core\Filament\Admin\Resources\TaxRates\TaxRateResource', 'index', trans('ip.tax_rates')),
            self::resource('Modules\Core\Filament\Company\Resources\CompanyUsers\CompanyUserResource', 'index', trans('ip.user_accounts')),
            self::resource('Modules\Core\Filament\Admin\Resources\Users\UserResource', 'index', trans('ip.user_accounts')),
            self::resource('Modules\Core\Filament\Admin\Resources\MailQueues\MailQueueResource', 'index', trans('ip.mail_queue')),
            self::resource('Modules\Core\Filament\Admin\Resources\MerchantClients\MerchantClientResource', 'index', trans('ip.merchant_clients')),
            self::page('Modules\Core\Filament\Admin\Pages\RolePermissionsPage', trans('ip.role_permissions')),
            ['divider' => true],
            self::page('Modules\Core\Filament\Company\Pages\CompanySettings', trans('ip.system_settings')),
            self::page('Modules\Core\Filament\Admin\Pages\Settings', trans('ip.system_settings')),
            self::page('Modules\Core\Filament\Admin\Pages\ImportV1Page', trans('ip.import_data')),
            self::page('Modules\Core\Filament\Company\Pages\MyCompanies', trans('ip.my_companies')),
        ]);
    }

    /**
     * v1 icon sidebar.
     *
     * @return array<int, array{label: string, icon: string, url: string}>
     */
    public static function sidebar(): array
    {
        $entries = [
            ['users', self::resource('Modules\Clients\Filament\Company\Resources\Relations\RelationResource', 'index', trans('ip.clients'))],
            ['file', self::resource('Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource', 'index', trans('ip.quotes'))],
            ['file-text', self::resource('Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource', 'index', trans('ip.invoices'))],
            ['money', self::resource('Modules\Payments\Filament\Company\Resources\Payments\PaymentResource', 'index', trans('ip.payments'))],
            ['database', self::resource('Modules\Products\Filament\Company\Resources\Products\ProductResource', 'index', trans('ip.products'))],
            ['check-square-o', self::resource('Modules\Projects\Filament\Company\Resources\Tasks\TaskResource', 'index', trans('ip.tasks'))],
            ['building', self::resource('Modules\Core\Filament\Admin\Resources\Companies\CompanyResource', 'index', trans('ip.companies'))],
            ['users', self::resource('Modules\Core\Filament\Admin\Resources\Users\UserResource', 'index', trans('ip.user_accounts'))],
            ['cogs', self::page('Modules\Core\Filament\Company\Pages\CompanySettings', trans('ip.system_settings'))],
            ['cogs', self::page('Modules\Core\Filament\Admin\Pages\Settings', trans('ip.system_settings'))],
        ];

        $items = [];

        foreach ($entries as [$icon, $entry]) {
            if ($entry !== null) {
                $items[] = ['label' => $entry['label'], 'icon' => $icon, 'url' => $entry['url']];
            }
        }

        return $items;
    }

    /**
     * v1 shows the navbar "#filter" box on index pages only.
     */
    public static function currentPageHasFilter(): bool
    {
        return str_ends_with((string) request()->route()?->getName(), '.index');
    }

    public static function filterPlaceholder(): string
    {
        return trans('ip.filter') . ' …';
    }

    public static function dashboardUrl(): ?string
    {
        try {
            return Filament::getCurrentOrDefaultPanel()->getUrl(Filament::getTenant());
        } catch (Throwable) {
            return null;
        }
    }

    public static function profileUrl(): ?string
    {
        try {
            return Filament::getProfileUrl();
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @param class-string $resource
     *
     * @return array{label: string, url: string}|null
     */
    protected static function resource(string $resource, string $page, string $label): ?array
    {
        if ( ! class_exists($resource) || ! is_subclass_of($resource, Resource::class)) {
            return null;
        }

        if ( ! in_array($resource, Filament::getResources(), true)) {
            return null;
        }

        try {
            if ( ! $resource::canViewAny()) {
                return null;
            }

            if ($page === 'create') {
                if ( ! $resource::canCreate()) {
                    return null;
                }

                // Resources that create through a modal on their list page have no `create` page.
                $url = $resource::hasPage('create')
                    ? $resource::getUrl('create')
                    : $resource::getUrl('index', ['action' => 'create']);
            } else {
                $url = $resource::getUrl($page);
            }
        } catch (Throwable) {
            return null;
        }

        return ['label' => $label, 'url' => $url];
    }

    /**
     * @param class-string $page
     *
     * @return array{label: string, url: string}|null
     */
    protected static function page(string $page, string $label): ?array
    {
        if ( ! class_exists($page) || ! is_subclass_of($page, Page::class)) {
            return null;
        }

        if ( ! in_array($page, Filament::getPages(), true)) {
            return null;
        }

        try {
            if ( ! $page::canAccess()) {
                return null;
            }

            return ['label' => $label, 'url' => $page::getUrl()];
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Drops unresolved entries, leading/trailing/double dividers.
     *
     * @param array<int, array<string, mixed>|null> $items
     *
     * @return array<int, array<string, mixed>>
     */
    protected static function clean(array $items): array
    {
        $clean = [];

        foreach (array_filter($items) as $item) {
            $isDivider = (bool) ($item['divider'] ?? false);

            if ($isDivider && ($clean === [] || (end($clean)['divider'] ?? false))) {
                continue;
            }

            $clean[] = $item;
        }

        while ($clean !== [] && (end($clean)['divider'] ?? false)) {
            array_pop($clean);
        }

        return $clean;
    }
}
