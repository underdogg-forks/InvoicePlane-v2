{{--
    Port of InvoicePlane v1.7.3 application/modules/clients/views/index.php
    Page class: Modules\Clients\Filament\Company\Resources\Relations\Pages\ListRelations
--}}
@php
    $resource = static::getResource();
    $statusTabs = ['active' => trans('ip.active'), 'inactive' => trans('ip.inactive'), 'all' => trans('ip.all')];
@endphp
{{-- `selected` holds the ticked row keys for v2's "merge clients" bulk action (not in v1). --}}
<x-core::legacy.page x-data="{ selected: [] }">
    <x-core::legacy.headerbar :title="trans('ip.clients')">

        <x-core::legacy.headerbar-item>
            <x-core::legacy.btn size="sm" icon="bars" class="submenu-toggle xl:hidden"
                                x-data x-on:click="$dispatch('ip-submenu-toggle')">
                {{ trans('ip.submenu') }}
            </x-core::legacy.btn>
            @if ($resource::canCreate())
                <x-core::legacy.btn variant="primary" size="sm" icon="plus" :href="$resource::getUrl('create')">
                    {{ trans('ip.new') }}
                </x-core::legacy.btn>
            @endif
        </x-core::legacy.headerbar-item>

        <x-core::legacy.headerbar-item class="hidden xl:block">
            <x-core::legacy.pager />
        </x-core::legacy.headerbar-item>

        @if (auth()->user()?->can(\Modules\Core\Enums\Permission::EDIT_RELATIONS->value))
            <x-core::legacy.headerbar-item x-show="selected.length > 0" x-cloak>
                <x-core::legacy.btn size="sm" icon="copy" class="merge-clients"
                                    x-on:click="$wire.mountTableBulkAction('merge', selected)">
                    {{ trans('ip.merge_clients') }} (<span x-text="selected.length"></span>)
                </x-core::legacy.btn>
            </x-core::legacy.headerbar-item>
        @endif

        <x-core::legacy.headerbar-item class="hidden xl:block">
            <x-core::legacy.btn-group class="btn-group-sm index-options">
                @foreach ($statusTabs as $key => $label)
                    <x-core::legacy.btn size="sm" :variant="$activeTab === $key ? 'primary' : 'default'"
                                        wire:click="$set('activeTab', '{{ $key }}')">
                        {{ $label }}
                    </x-core::legacy.btn>
                @endforeach
            </x-core::legacy.btn-group>
        </x-core::legacy.headerbar-item>

    </x-core::legacy.headerbar>

    <div id="submenu" x-data="{ open: false }" x-on:ip-submenu-toggle.window="open = ! open">
        <div id="ip-submenu-collapse" class="xl:hidden" x-show="open" x-cloak>
            <div class="submenu-row p-[5px]">
                <x-core::legacy.pager />
            </div>
            <div class="submenu-row p-[5px]">
                <x-core::legacy.btn-group class="btn-group-sm index-options">
                    @foreach ($statusTabs as $key => $label)
                        <x-core::legacy.btn size="sm" :variant="$activeTab === $key ? 'primary' : 'default'"
                                            wire:click="$set('activeTab', '{{ $key }}')">
                            {{ $label }}
                        </x-core::legacy.btn>
                    @endforeach
                </x-core::legacy.btn-group>
            </div>
        </div>
    </div>

    <x-core::legacy.content table>

        <x-core::legacy.alerts />

        <div id="filter_results" class="min-h-[300px]">
            @include('clients::filament.company.resources.relations.partials.client-table', ['records' => $this->getTableRecords(), 'selectable' => auth()->user()?->can(\Modules\Core\Enums\Permission::EDIT_RELATIONS->value) ?? false])
        </div>

    </x-core::legacy.content>
</x-core::legacy.page>
