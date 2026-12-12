{{--
    Port of InvoicePlane v1.7.3 application/modules/settings/views/index.php and its
    partial_settings_{general,invoices,quotes,taxes,email}.php tab panes.
    Page class: Modules\Core\Filament\Company\Pages\CompanySettings

    Every field is the real Filament component of the page's form (state path = setting key),
    placed in the v1 tab / panel it belongs to. Only the settings the v2 company page owns are
    shown; v1 settings without a v2 company setting are omitted, among them the whole
    "Online Payment", "Projects" and "Updates" tabs (partial_settings_online_payment.php,
    partial_settings_projects_tasks.php, partial_settings_updates.php, versions.php), the
    "Interface" options and the Sumex panel.
    v2-only settings sit in the closest v1 panel: company name + time format -> "General",
    branding colours / font -> "Interface", invoice number prefix -> "Invoices",
    revenue chart toggle -> "Dashboard", cron frequency -> "System Settings".
--}}
@php
    use Modules\Core\Filament\Company\Pages\Dashboard;
    use Modules\Core\Models\Setting;

    $tabs = [
        'settings-general' => trans('ip.general'),
        'settings-invoices' => trans('ip.invoices'),
        'settings-quotes' => trans('ip.quotes'),
        'settings-taxes' => trans('ip.taxes'),
        'settings-email' => trans('ip.email'),
    ];
@endphp
<x-core::legacy.page>
    <x-core::legacy.form submit="save" id="form-settings">
        <x-core::legacy.headerbar :title="trans('ip.settings')">
            <x-core::legacy.header-buttons hide-cancel />
        </x-core::legacy.headerbar>

        <x-core::legacy.tabs :tabs="$tabs" nav-id="settings-tabs" class="tabs-below">

            <x-core::legacy.row class="px-[15px] pt-[15px]">
                <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">
                    <x-core::legacy.alerts />
                </x-core::legacy.col>
            </x-core::legacy.row>

            {{-- partial_settings_general.php --}}
            <x-core::legacy.tab-pane name="settings-general">
                <x-core::legacy.row class="px-[15px]">
                    <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">

                        <x-core::legacy.panel :heading="trans('ip.general')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_COMPANY_NAME" />
                                </x-core::legacy.col>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_DATE_FORMAT" />
                                    <x-core::legacy.field :name="Setting::KEY_TIME_FORMAT" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.amount_settings')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_CURRENCY_CODE" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.dashboard')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Dashboard::SETTING_QUOTE_OVERVIEW_PERIOD" />
                                </x-core::legacy.col>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Dashboard::SETTING_INVOICE_OVERVIEW_PERIOD" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_DASHBOARD_SHOW_REVENUE_CHART" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.interface')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_PRIMARY_COLOR" />
                                    <x-core::legacy.field :name="Setting::KEY_FONT_FAMILY" />
                                </x-core::legacy.col>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_ACCENT_COLOR" />
                                    <x-core::legacy.field :name="Setting::KEY_FONT_SIZE" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.system_settings')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_CRON_FREQUENCY" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                    </x-core::legacy.col>
                </x-core::legacy.row>
            </x-core::legacy.tab-pane>

            {{-- partial_settings_invoices.php --}}
            <x-core::legacy.tab-pane name="settings-invoices">
                <x-core::legacy.row class="px-[15px]">
                    <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">

                        <x-core::legacy.panel :heading="trans('ip.invoices')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_NUMBERING_ID" />
                                </x-core::legacy.col>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_NUMBER_PREFIX" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.pdf_settings')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_PDF_MARK_SENT" />
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_PDF_PASSWORD" />
                                </x-core::legacy.col>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_PDF_WATERMARK" />
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_LOGO" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.invoice_templates')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_PDF_TEMPLATE" />
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_PAID_PDF_TEMPLATE" />
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_OVERDUE_PDF_TEMPLATE" />
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_PUBLIC_TEMPLATE" />
                                </x-core::legacy.col>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_EMAIL_TEMPLATE" />
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_PAID_EMAIL_TEMPLATE" />
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_OVERDUE_EMAIL_TEMPLATE" />
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_PDF_FOOTER" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.qr_code_settings')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_QR_CODE_ENABLED" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.email_settings')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_EMAIL_SUBJECT" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.other_settings')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_DEFAULT_TERMS" />
                                </x-core::legacy.col>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_INVOICE_DEFAULT_FOOTER" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                    </x-core::legacy.col>
                </x-core::legacy.row>
            </x-core::legacy.tab-pane>

            {{-- partial_settings_quotes.php --}}
            <x-core::legacy.tab-pane name="settings-quotes">
                <x-core::legacy.row class="px-[15px]">
                    <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">

                        <x-core::legacy.panel :heading="trans('ip.quote')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_QUOTE_VALIDITY_DAYS" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.pdf_settings')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_QUOTE_PDF_MARK_SENT" />
                                </x-core::legacy.col>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_QUOTE_PDF_PASSWORD" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.quote_templates')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_QUOTE_PDF_TEMPLATE" />
                                    <x-core::legacy.field :name="Setting::KEY_QUOTE_PUBLIC_TEMPLATE" />
                                </x-core::legacy.col>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_QUOTE_EMAIL_TEMPLATE" />
                                    <x-core::legacy.field :name="Setting::KEY_QUOTE_PDF_FOOTER" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                    </x-core::legacy.col>
                </x-core::legacy.row>
            </x-core::legacy.tab-pane>

            {{-- partial_settings_taxes.php --}}
            <x-core::legacy.tab-pane name="settings-taxes">
                <x-core::legacy.row class="px-[15px]">
                    <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">

                        <x-core::legacy.panel :heading="trans('ip.taxes')">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_DEFAULT_INVOICE_TAX_RATE_ID" />
                                </x-core::legacy.col>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field :name="Setting::KEY_DEFAULT_QUOTE_TAX_RATE_ID" />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </x-core::legacy.panel>

                    </x-core::legacy.col>
                </x-core::legacy.row>
            </x-core::legacy.tab-pane>

            {{-- partial_settings_email.php --}}
            <x-core::legacy.tab-pane name="settings-email">
                <x-core::legacy.row class="px-[15px]">
                    <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">

                        <x-core::legacy.panel :heading="trans('ip.email')">
                            <x-core::legacy.field :name="Setting::KEY_EMAIL_FROM_ADDRESS" />
                            <x-core::legacy.field :name="Setting::KEY_EMAIL_SEND_METHOD" />

                            <div id="div-smtp-settings">
                                <x-core::legacy.field :name="Setting::KEY_SMTP_HOST" />
                                <x-core::legacy.field :name="Setting::KEY_SMTP_USERNAME" />
                                <x-core::legacy.field :name="Setting::KEY_SMTP_PASSWORD" />
                                <x-core::legacy.field :name="Setting::KEY_SMTP_PORT" />
                                <x-core::legacy.field :name="Setting::KEY_SMTP_SECURITY" />
                                <x-core::legacy.field :name="Setting::KEY_SMTP_VERIFY_CERTS" />
                            </div>
                        </x-core::legacy.panel>

                    </x-core::legacy.col>
                </x-core::legacy.row>
            </x-core::legacy.tab-pane>

        </x-core::legacy.tabs>
    </x-core::legacy.form>
</x-core::legacy.page>
