{{--
    Port of InvoicePlane v1.7.3 application/modules/users/views/partial_users_table.php
    $records: iterable<Modules\Core\Models\User> (the list page's Filament table records).
    v1 "user type" = the user's Spatie role(s) in v2. The v1 "Assigned Clients" button
    (user_clients module) is omitted: v2 users have no client assignment (no users.relation_id column).
    Delete is hidden for super admins, exactly as the table's own delete action is.
--}}
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.name') }}</th>
        <th>{{ trans('ip.user_type') }}</th>
        <th>{{ trans('ip.email_address') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $user)
        <tr wire:key="user-row-{{ $user->getKey() }}">
            <td>{{ $user->name }}</td>
            <td>{{ $user->getRoleNames()->map(fn (string $role) => str($role)->replace('_', ' ')->title())->implode(', ') }}</td>
            <td>{{ $user->email }}</td>
            <td>
                @include('core::filament.admin.partials.row-options', ['record' => $user, 'delete' => ! $user->isSuperAdmin()])
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
