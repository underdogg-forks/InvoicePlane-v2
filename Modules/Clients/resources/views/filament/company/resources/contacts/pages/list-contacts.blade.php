{{--
    v2-only resource (v1 kept contact data inside the client form) in the v1 index layout,
    modelled on InvoicePlane v1.7.3 application/modules/clients/views/index.php
    Page class: Modules\Clients\Filament\Company\Resources\Contacts\Pages\ListContacts

    The v1 Active / Inactive / All switch is not ported: contacts have no status column.
--}}
@php
    $resource = static::getResource();
@endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.contacts')">

        <x-core::legacy.headerbar-item>
            <x-core::legacy.btn size="sm" icon="bars" class="submenu-toggle xl:hidden"
                                x-data x-on:click="$dispatch('ip-submenu-toggle')">
                {{ trans('ip.submenu') }}
            </x-core::legacy.btn>
            @if ($resource::canCreate())
                <x-core::legacy.btn variant="primary" size="sm" icon="plus" :href="$resource::getUrl('create')"
                                    aria-label="{{ trans('ip.new') }} {{ $resource::getModelLabel() }}">
                    {{ trans('ip.new') }}
                </x-core::legacy.btn>
            @endif
        </x-core::legacy.headerbar-item>

        <x-core::legacy.headerbar-item class="hidden xl:block">
            <x-core::legacy.pager />
        </x-core::legacy.headerbar-item>

    </x-core::legacy.headerbar>

    <div id="submenu" x-data="{ open: false }" x-on:ip-submenu-toggle.window="open = ! open">
        <div id="ip-submenu-collapse" class="xl:hidden" x-show="open" x-cloak>
            <div class="submenu-row p-[5px]">
                <x-core::legacy.pager />
            </div>
        </div>
    </div>

    <x-core::legacy.content table>

        <x-core::legacy.alerts />

        <div id="filter_results" class="min-h-[300px]">
            @include('clients::filament.company.resources.contacts.partials.contact-table', ['records' => $this->getTableRecords()])
        </div>

    </x-core::legacy.content>
</x-core::legacy.page>
