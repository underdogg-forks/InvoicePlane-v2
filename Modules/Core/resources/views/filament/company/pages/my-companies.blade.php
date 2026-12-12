{{--
    v2-only page (InvoicePlane v1.7.3 was single-company, there is no v1 view) laid out with the
    v1 index-page conventions: "#headerbar" + "#content.table-content" + striped table with an
    options column — modelled on v1 application/modules/users/views/{index,partial_users_table}.php.
    Page class: Modules\Core\Filament\Company\Pages\MyCompanies

    Rows come from the page's Filament table (so the navbar filter / search keeps working); the
    "Switch" button mounts the table's `switch` record action.
--}}
@php
    $current = filament()->getTenant();
    $role = $this->roleLabel();
@endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.my_companies')" />

    <x-core::legacy.content table>

        <x-core::legacy.alerts />

        <div id="filter_results" class="min-h-[300px]">
            <x-core::legacy.table striped hover>
                <thead>
                <tr>
                    <th>{{ trans('ip.name') }}</th>
                    <th>{{ trans('ip.search_code') }}</th>
                    <th>{{ trans('ip.role') }}</th>
                    <th>{{ trans('ip.options') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($this->getTableRecords() as $company)
                    <tr data-company-id="{{ $company->getKey() }}">
                        <td>
                            {{ $company->name }}
                            @if ($current && $current->getKey() === $company->getKey())
                                <x-core::legacy.label status="active" class="ml-[5px]">{{ trans('ip.active') }}</x-core::legacy.label>
                            @endif
                        </td>
                        <td>{{ $company->search_code }}</td>
                        <td>{{ $role }}</td>
                        <td>
                            <x-core::legacy.btn size="sm" icon="sign-in" class="btn-switch-company"
                                                wire:click="mountTableAction('switch', '{{ $company->getKey() }}')"
                                                wire:loading.attr="disabled">
                                {{ trans('ip.switch') }}
                            </x-core::legacy.btn>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </x-core::legacy.table>
        </div>

    </x-core::legacy.content>
</x-core::legacy.page>
