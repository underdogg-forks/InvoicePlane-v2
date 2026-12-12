{{--
    Port of InvoicePlane v1.7.3 application/modules/invoices/views/index.php
    Page class: Modules\Invoices\Filament\Company\Resources\Invoices\Pages\ListInvoices

    v1 status buttons All / Draft / Sent / Viewed / Paid / Overdue are the page's Filament list tabs
    (InvoiceStatus enum). v1 opened modal_create_invoice from "New"; here "New" links to the create page.
--}}
@php
    $resource = static::getResource();
    $statusTabs = [
        'all' => trans('ip.all'), 'draft' => trans('ip.draft'), 'sent' => trans('ip.sent'),
        'viewed' => trans('ip.viewed'), 'paid' => trans('ip.paid'), 'overdue' => trans('ip.overdue'),
    ];
@endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.invoices')">

        <x-core::legacy.headerbar-item>
            <x-core::legacy.btn size="sm" icon="bars" class="submenu-toggle xl:hidden"
                                x-data x-on:click="$dispatch('ip-submenu-toggle')">
                {{ trans('ip.submenu') }}
            </x-core::legacy.btn>
            @if ($resource::canCreate())
                <x-core::legacy.btn variant="primary" size="sm" icon="plus" class="create-invoice" :href="$resource::getUrl('create')">
                    {{ trans('ip.new') }}
                </x-core::legacy.btn>
            @endif
        </x-core::legacy.headerbar-item>

        <x-core::legacy.headerbar-item class="hidden xl:block">
            <x-core::legacy.pager />
        </x-core::legacy.headerbar-item>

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
            @include('invoices::filament.company.resources.invoices.partials.invoice-table', ['records' => $this->getTableRecords()])
        </div>

    </x-core::legacy.content>
</x-core::legacy.page>
