{{--
    Port of InvoicePlane v1.7.3 application/modules/settings/views/index.php and its partials
    partial_settings_{general,invoices,quotes,taxes,email,online_payment,projects_tasks,updates}.php
    Page class: Modules\Core\Filament\Admin\Pages\Settings

    v1 layout: headerbar with Save only, "#settings-tabs" nav-tabs, one ".tab-pane" per partial,
    each a centred column of panels whose fields sit two per row.
    Every input is the page's own Filament form field (Settings::getFormSchema()), addressed by
    its state path ("settings.<key>"). $layout below maps the v2 settings onto v1's tabs/panels/rows.

    v1 settings without a v2 counterpart are not shown: SUMEX panel, QR-code tag panel, "remove
    logo" links, default invoice-tax placement / item-tax inclusion, online-payment master switch
    and "add provider" select (v2 has fixed Stripe + PayPal panels), version-history link.
--}}
@php
    use Modules\Core\Filament\Admin\Pages\Settings;

    // tab id => [label, panels]; panel = [heading, rows, heading field (optional)];
    // row = 'hr' | [left field, right field (optional)] | [[left fields…], [right fields…]]
    $layout = [
        'settings-general' => [trans('ip.general'), [
            [trans('ip.general'), [
                ['language', 'theme'],
                ['first_day_of_the_week', 'date_format'],
                ['default_country', 'number_of_items_in_list'],
            ]],
            [trans('ip.amount_settings'), [
                ['currency_symbol', 'currency_symbol_placement'],
                ['currency_code', 'tax_rate_decimal_places'],
                ['number_format', 'default_decimals_for_items'],
            ]],
            [trans('ip.dashboard'), [
                ['quote_overview_period', 'invoice_overview_period'],
                ['disable_the_quickactions'],
            ]],
            [trans('ip.interface'), [
                ['disable_sidebar', 'custom_title'],
                ['use_monospace_font_for_amounts', 'login_logo'],
                ['open_reports_in_new_tab', 'display_responsive_item_list'],
            ]],
            [trans('ip.system_settings'), [
                ['send_all_emails_bcc', 'cron_key'],
            ]],
        ]],
        'settings-invoices' => [trans('ip.invoices'), [
            [trans('ip.invoices'), [
                [['default_invoice_group', 'default_invoice_terms'], ['invoice_default_payment_method', 'invoices_due_after', 'generate_invoice_number_for_draft', 'einvoicing']],
            ]],
            [trans('ip.pdf_settings'), [
                [['mark_invoices_sent_pdf', 'invoice_pre_password'], ['pdf_watermark', 'invoice_logo']],
            ]],
            [trans('ip.invoice_templates'), [
                [['pdf_invoice_template', 'pdf_invoice_template_paid', 'pdf_invoice_template_overdue', 'public_invoice_template'], ['email_invoice_template', 'email_invoice_template_paid', 'email_invoice_template_overdue']],
                ['pdf_invoice_footer'],
            ]],
            [trans('ip.qr_code_settings'), [
                ['qr_code'],
                ['qr_code_recipient', 'qr_code_iban'],
                ['qr_code_bic', 'qr_code_remittance_text'],
            ]],
            [trans('ip.email_settings'), [
                ['automatic_email_on_recur'],
            ]],
            [trans('ip.other_settings'), [
                ['read_only_toggle', 'no_update_invoice_due_date_mail'],
            ]],
        ]],
        'settings-quotes' => [trans('ip.quotes'), [
            [trans('ip.quote'), [
                [['default_quote_group', 'default_quote_notes'], ['quotes_expire_after', 'generate_quote_number_for_draft']],
            ]],
            [trans('ip.pdf_settings'), [
                ['mark_quotes_as_sent_when_pdf_is_generated', 'quote_standard_password'],
            ]],
            [trans('ip.quote_templates'), [
                [['quote_default_pdf_template', 'quote_default_public_pdf_template'], ['quote_default_email_template']],
                ['quote_footer'],
            ]],
        ]],
        'settings-taxes' => [trans('ip.taxes'), [
            [trans('ip.taxes'), [
                ['default_invoice_tax_rate', 'default_item_tax_rate'],
            ]],
        ]],
        'settings-email' => [trans('ip.email'), [
            [trans('ip.email'), [
                ['email_pdf_attachment', 'email_send_method'],
                'hr',
                ['smtp_server_address', 'smtp_mail_from'],
                ['smtp_authentication'],
                ['smtp_username', 'smtp_password'],
                ['smtp_port', 'smtp_security'],
                ['smtp_verify_certs'],
            ]],
        ]],
        'settings-online-payment' => [trans('ip.online_payment'), [
            [trans('ip.stripe'), [
                ['api_key', 'publishable_key'],
                'hr',
                ['stripe_currency', 'stripe_online_payment_method'],
            ], 'stripe_enabled'],
            [trans('ip.paypal'), [
                ['paypal_client_id', 'paypal_secret'],
                ['paypal_test_mode'],
                'hr',
                ['paypal_currency', 'paypal_online_payment_method'],
            ], 'paypal_enabled'],
        ]],
        'settings-projects-tasks' => [trans('ip.projects'), [
            [trans('ip.projects'), [
                ['enable_the_projects_module', 'default_hourly_rate'],
            ]],
        ]],
        'settings-updates' => [trans('ip.updates'), [
            [trans('ip.updatecheck'), [
                ['auto_check_updates', 'auto_install_security_updates'],
                ['update_channel', 'update_check_interval'],
                ['update_notification_email', 'current_version'],
            ]],
        ]],
    ];
@endphp
<x-core::legacy.page>
    <x-core::legacy.form submit="submit" id="form-settings">

        <x-core::legacy.headerbar :title="trans('ip.settings')">
            <x-core::legacy.header-buttons hide-cancel />
        </x-core::legacy.headerbar>

        <x-core::legacy.tabs :tabs="collect($layout)->map(fn (array $tab) => $tab[0])->all()" nav-id="settings-tabs" class="tabs-below">

            <x-core::legacy.row class="px-[15px] pt-[15px]">
                <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">
                    <x-core::legacy.alerts />
                </x-core::legacy.col>
            </x-core::legacy.row>

            @foreach ($layout as $tabId => [$tabLabel, $panels])
                <x-core::legacy.tab-pane :name="$tabId" class="px-[15px]">
                    <x-core::legacy.row>
                        <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">

                            @foreach ($panels as $panel)
                                <x-core::legacy.panel>
                                    <x-slot:heading>
                                        {{ $panel[0] }}
                                        @isset($panel[2])
                                            {{-- v1 gateway panels: "Enabled" checkbox on the right of the heading --}}
                                            <x-core::legacy.field :name="'settings.' . $panel[2]" class="pull-right" no-margin />
                                        @endisset
                                    </x-slot:heading>

                                    @foreach ($panel[1] as $row)
                                        @if ($row === 'hr')
                                            <hr>
                                        @else
                                            <x-core::legacy.row>
                                                @foreach ($row as $column)
                                                    <x-core::legacy.col xs="12" md="6">
                                                        @foreach ((array) $column as $field)
                                                            <x-core::legacy.field :name="'settings.' . $field" />
                                                        @endforeach
                                                    </x-core::legacy.col>
                                                @endforeach
                                            </x-core::legacy.row>
                                        @endif
                                    @endforeach

                                    @if ($tabId === 'settings-updates')
                                        {{-- v1 "#updatecheck-no-updates": the schema's disabled placeholder action --}}
                                        <x-core::legacy.btn id="updatecheck-no-updates" size="sm" disabled>
                                            {{ trans('ip.no_updates_available') }}
                                        </x-core::legacy.btn>
                                    @endif
                                </x-core::legacy.panel>
                            @endforeach

                            @if ($tabId === 'settings-updates')
                                <x-core::legacy.panel :heading="trans('ip.invoiceplane_news')">
                                    <div id="ipnews-container">
                                        @foreach (Settings::NEWS as [$newsTitle, $newsText, $newsType])
                                            <x-core::legacy.alert :type="$newsType" :no-margin="$loop->last">
                                                <b>{{ $newsTitle }}</b><br>
                                                {{ $newsText }}
                                            </x-core::legacy.alert>
                                        @endforeach
                                    </div>
                                </x-core::legacy.panel>
                            @endif

                        </x-core::legacy.col>
                    </x-core::legacy.row>
                </x-core::legacy.tab-pane>
            @endforeach

        </x-core::legacy.tabs>

    </x-core::legacy.form>
</x-core::legacy.page>
