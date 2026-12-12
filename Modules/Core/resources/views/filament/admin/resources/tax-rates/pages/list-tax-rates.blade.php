{{--
    Port of InvoicePlane v1.7.3 application/modules/tax_rates/views/index.php
    Page class: Modules\Core\Filament\Admin\Resources\TaxRates\Pages\ListTaxRates
--}}
@include('core::filament.admin.partials.index', [
    'title' => trans('ip.tax_rates'),
    'table' => 'core::filament.admin.resources.tax-rates.partials.tax-rates-table',
])
