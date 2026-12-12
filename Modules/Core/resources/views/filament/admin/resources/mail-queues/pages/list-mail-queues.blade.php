{{--
    Port of InvoicePlane v1.7.3 application/modules/tax_rates/views/index.php (v1 index pattern; v2-only resource)
    Page class: Modules\Core\Filament\Admin\Resources\MailQueues\Pages\ListMailQueues
--}}
@include('core::filament.admin.partials.index', [
    'title' => trans('ip.mail_queue'),
    'table' => 'core::filament.admin.resources.mail-queues.partials.mail-queues-table',
])
