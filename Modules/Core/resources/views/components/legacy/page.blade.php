{{--
    Legacy (InvoicePlane v1.7.3) page shell.

    Wraps Filament's own page component so every Filament feature keeps
    working (action modals, unsaved-changes alert, render hooks, widgets),
    while the visible chrome is the v1 "#headerbar" + "#content" layout.
    The Filament page header is suppressed by Modules\Core\Filament\Concerns\HasLegacyLayout.
--}}
<x-filament-panels::page {{ $attributes->class(['ip-legacy-page text-[14px] leading-[1.428571429] text-[#333]']) }}>
    {{-- v1 navbar "#filter" box (LegacyNavbar) -> this page's Filament table search. --}}
    @if ($this instanceof \Filament\Tables\Contracts\HasTable)
        <div class="hidden" x-data x-on:ip-legacy-filter.window="$wire.set('tableSearch', $event.detail)"></div>
    @endif

    {{ $slot }}

    {{-- Filament only renders action modals for table pages from inside its table view,
         which legacy list pages replace with a v1 table — so render them here. --}}
    @if ($this instanceof \Filament\Tables\Contracts\HasTable)
        <x-filament-actions::modals />
    @endif
</x-filament-panels::page>
