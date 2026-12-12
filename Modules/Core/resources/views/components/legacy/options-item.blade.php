{{--
    One entry of a v1 dropdown menu. Renders a link when `href` is given, otherwise a button
    (v1 ".dropdown-button") — use wire:click / x-on:click on it. `divider` renders a v1 ".divider".
--}}
@props(['href' => null, 'icon' => null, 'divider' => false])
@if ($divider)
    <li role="separator" class="divider my-[9px] h-px overflow-hidden bg-[#e5e5e5]"></li>
@else
    <li>
        @php $classes = 'dropdown-button flex w-full items-center gap-[6px] whitespace-nowrap bg-transparent px-[10px] py-[3px] text-left text-[14px] font-normal leading-[1.428571429] !text-[#333] !no-underline hover:bg-[#f5f5f5] hover:!text-[#262626] cursor-pointer'; @endphp
        @if ($href)
            <a href="{{ $href }}" {{ $attributes->class($classes) }}>@if ($icon)<x-core::legacy.icon :name="$icon" class="fa-margin" />@endif<span>{{ $slot }}</span></a>
        @else
            <button type="button" {{ $attributes->class($classes) }} x-on:click="open = false">@if ($icon)<x-core::legacy.icon :name="$icon" class="fa-margin" />@endif<span>{{ $slot }}</span></button>
        @endif
    </li>
@endif
