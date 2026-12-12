{{--
    Port of InvoicePlane v1.7.3 application/modules/users/views/partial_users_table.php
    Rendered by pages/list-company-users.blade.php (page class …\CompanyUsers\Pages\ListCompanyUsers).
    $records: iterable<Modules\Core\Models\User> (the list page's Filament table records).

    - v1 "user type" (administrator / guest) is v2's role.
    - v1 "Edit" and "Assigned clients" have no v2 counterpart in the company panel (accounts are not
      edited here). v1 "Delete" is v2's `remove` table action: it detaches the member from this
      company (Filament confirmation modal) and never deletes the account itself.
--}}
@php
    use Modules\Core\Enums\UserRole;
    use Modules\Core\Filament\Company\Resources\CompanyUsers\CompanyUserResource;

    if ($records instanceof \Illuminate\Contracts\Pagination\Paginator) {
        $records->getCollection()->loadMissing('roles');
    }
@endphp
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
        <tr wire:key="company-user-row-{{ $user->getKey() }}">
            <td>{{ $user->name }}</td>
            <td>{{ $user->roles->map(fn ($role) => UserRole::tryFrom($role->name)?->label() ?? $role->name)->implode(', ') }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <x-core::legacy.options class="btn-group-sm">
                    @if (CompanyUserResource::canDelete($user))
                        <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('remove', '{{ $user->getKey() }}')">
                            {{ trans('ip.remove') }}
                        </x-core::legacy.options-item>
                    @endif
                </x-core::legacy.options>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
