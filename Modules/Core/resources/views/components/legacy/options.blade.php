{{--
    v1 row "Options" dropdown (".options.btn-group" + ".dropdown-menu").
    Children: <x-core::legacy.options-item>.
--}}
@props(['label' => null, 'size' => 'sm', 'icon' => 'cog', 'variant' => 'default', 'align' => 'right'])
<div x-data="{ open: false }" x-on:click.outside="open = false" x-on:keydown.escape.window="open = false"
     {{ $attributes->class(['options btn-group relative inline-block align-middle']) }}>
    <x-core::legacy.btn :variant="$variant" :size="$size" :icon="$icon" class="dropdown-toggle" x-on:click="open = ! open"
                        aria-haspopup="true" x-bind:aria-expanded="open.toString()">
        {{ $label ?? trans('ip.options') }}
    </x-core::legacy.btn>
    <ul x-show="open" x-cloak x-transition.opacity.duration.100ms
        @class(['dropdown-menu absolute top-full z-[1000] mt-[2px] min-w-[160px] list-none rounded-[4px] border border-[rgba(0,0,0,.15)] bg-white py-[5px] text-left text-[14px] shadow-[0_6px_12px_rgba(0,0,0,.175)]', 'right-0' => $align === 'right', 'left-0' => $align !== 'right'])>
        {{ $slot }}
    </ul>
</div>
