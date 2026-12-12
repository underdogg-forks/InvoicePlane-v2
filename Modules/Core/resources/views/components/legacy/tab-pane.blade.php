{{-- One pane of <x-core::legacy.tabs>. `rich` is v1 ".tab-rich-content" (15px padding). --}}
@props(['name', 'rich' => false])
<div id="{{ $name }}" x-show="tab === @js($name)" x-cloak {{ $attributes->class(['tab-pane', 'tab-rich-content p-[15px]' => $rich]) }}>
    {{ $slot }}
</div>
