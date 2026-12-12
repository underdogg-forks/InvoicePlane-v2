{{--
    Bootstrap 3 ".nav.nav-tabs" + ".tab-content" driven by Alpine.
    tabs: ['key' => 'Label', ...]; each pane is <x-core::legacy.tab-pane name="key">.
--}}
@props(['tabs' => [], 'active' => null, 'navId' => 'submenu'])
<div x-data="{ tab: @js($active ?? array_key_first($tabs)) }" {{ $attributes->class(['tabbable']) }}>
    <ul id="{{ $navId }}" class="nav nav-tabs nav-tabs-noborder m-0 flex list-none flex-wrap border-b border-[#ddd] bg-white px-[15px] pt-[8px]">
        @foreach ($tabs as $key => $label)
            <li class="-mb-px" x-bind:class="tab === @js($key) ? 'active' : ''">
                <a href="#{{ $key }}" data-toggle="tab" x-on:click.prevent="tab = @js($key)"
                   class="mr-[2px] block rounded-t-[4px] border border-transparent px-[15px] py-[10px] text-[14px] leading-[1.428571429] !no-underline"
                   x-bind:class="tab === @js($key) ? '!text-[#555] bg-white !border-[#ddd] !border-b-white cursor-default' : '!text-[#2C8EDD] hover:bg-[#eee] hover:!border-[#eee]'">{{ $label }}</a>
            </li>
        @endforeach
    </ul>
    <div class="tab-content">
        {{ $slot }}
    </div>
</div>
