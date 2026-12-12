{{--
    Port of InvoicePlane v1.7.3 application/modules/tax_rates/views/index.php (v1 index pattern; v2-only resource)
    Page class: Modules\Core\Filament\Admin\Resources\MerchantClients\Pages\ListMerchantClients
--}}
@include('core::filament.admin.partials.index', [
    'title' => trans('ip.merchant_clients'),
    'table' => 'core::filament.admin.resources.merchant-clients.partials.merchant-clients-table',
])
