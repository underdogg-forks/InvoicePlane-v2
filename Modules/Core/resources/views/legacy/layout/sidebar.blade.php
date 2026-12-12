{{--
    Port of InvoicePlane v1.7.3 application/modules/layout/views/includes/sidebar.php
    (the 66px icon strip left of "#main-content") to Blade + Tailwind.

    Rendered by Modules\Core\Filament\Livewire\LegacySidebar, the panel's sidebar component.
--}}
<aside class="sidebar fi-sidebar-legacy hidden w-[66px] shrink-0 border-r border-[#ddd] bg-white md:block">
    <ul class="m-0 list-none p-0">
        @foreach ($items as $item)
            <li>
                <a href="{{ $item['url'] }}" title="{{ $item['label'] }}" data-placement="right"
                   class="tip block border-b border-[#ddd] p-[11px] text-center text-[18px] text-[#555] no-underline hover:text-[#2C8EDD]">
                    <x-core::legacy.icon :name="$item['icon']" size="w-[18px] h-[18px]" />
                </a>
            </li>
        @endforeach
    </ul>
</aside>
