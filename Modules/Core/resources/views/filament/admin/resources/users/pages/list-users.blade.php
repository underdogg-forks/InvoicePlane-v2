{{--
    Port of InvoicePlane v1.7.3 application/modules/users/views/index.php
    Page class: Modules\Core\Filament\Admin\Resources\Users\Pages\ListUsers
--}}
@include('core::filament.admin.partials.index', [
    'title' => trans('ip.users'),
    'table' => 'core::filament.admin.resources.users.partials.users-table',
])
