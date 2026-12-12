{{--
    Port of InvoicePlane v1.7.3 application/modules/email_templates/views/index.php
    Page class: Modules\Core\Filament\Admin\Resources\EmailTemplates\Pages\ListEmailTemplates
--}}
@include('core::filament.admin.partials.index', [
    'title' => trans('ip.email_templates'),
    'table' => 'core::filament.admin.resources.email-templates.partials.email-templates-table',
])
