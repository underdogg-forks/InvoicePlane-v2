{{--
    Port of InvoicePlane v1.7.3 application/modules/users/views/index.php
    Page class: Modules\Core\Filament\Company\Resources\CompanyUsers\Pages\ListCompanyUsers

    v2's company panel lists the company's team members (existing user accounts attached to the
    company). v1 "New" opened the user form; here it mounts the page's `add_user` Filament action
    ("Add Team Member": attach an existing account by email) — there is no user form in this panel.
--}}
@php
    $resource = static::getResource();
@endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.users')">

        <x-core::legacy.headerbar-item>
            @if ($resource::canCreate())
                <x-core::legacy.btn variant="primary" size="sm" icon="plus" id="btn-add-team-member"
                                    title="{{ trans('ip.add_team_member') }}" wire:click="mountAction('add_user')">
                    {{ trans('ip.new') }}
                </x-core::legacy.btn>
            @endif
        </x-core::legacy.headerbar-item>

        <x-core::legacy.headerbar-item>
            <x-core::legacy.pager />
        </x-core::legacy.headerbar-item>

    </x-core::legacy.headerbar>

    <x-core::legacy.content table>

        <x-core::legacy.alerts />

        <div id="filter_results">
            @include('core::filament.company.resources.company-users.partials.users-table', ['records' => $this->getTableRecords()])
        </div>

    </x-core::legacy.content>
</x-core::legacy.page>
