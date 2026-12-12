{{--
    Port of InvoicePlane v1.7.3 application/modules/quotes/views/index.php
    Page class: Modules\Quotes\Filament\Company\Resources\Quotes\Pages\ListQuotes

    v1 status buttons All / Draft / Sent / Viewed / Approved / Rejected / Canceled are the page's
    Filament list tabs. v2's QuoteStatus has no "canceled"; its v2-only "converted" status takes
    that last position. v1's "New" opened modal_create_quote — here it links to the create page.
--}}
@php
    $resource = static::getResource();
    $statusTabs = collect($this->getCachedTabs())->map(fn ($tab) => $tab->getLabel())->all();
@endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.quotes')">

        <x-core::legacy.headerbar-item>
            <x-core::legacy.btn size="sm" icon="bars" class="submenu-toggle xl:hidden"
                                x-data x-on:click="$dispatch('ip-submenu-toggle')">
                {{ trans('ip.submenu') }}
            </x-core::legacy.btn>
            @if ($resource::canCreate())
                <x-core::legacy.btn variant="primary" size="sm" icon="plus" class="create-quote" :href="$resource::getUrl('create')">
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
                                        data-status="{{ $key }}" wire:click="$set('activeTab', '{{ $key }}')">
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
                <x-core::legacy.btn-group class="btn-group-sm index-options flex-wrap">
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
            @include('quotes::filament.company.resources.quotes.partials.quote-table', ['records' => $this->getTableRecords()])
        </div>

    </x-core::legacy.content>
</x-core::legacy.page>
