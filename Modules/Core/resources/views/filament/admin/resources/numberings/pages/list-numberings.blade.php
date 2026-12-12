{{--
    Port of InvoicePlane v1.7.3 application/modules/invoice_groups/views/index.php
    Page class: Modules\Core\Filament\Admin\Resources\Numberings\Pages\ListNumberings
--}}
@include('core::filament.admin.partials.index', [
    'title' => trans('ip.invoice_groups'),
    'table' => 'core::filament.admin.resources.numberings.partials.numberings-table',
])
