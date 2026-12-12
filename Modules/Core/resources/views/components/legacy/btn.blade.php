{{--
    Bootstrap 3 ".btn" in Tailwind.
    variant: default | primary | success | info | warning | danger | link
    size:    md | sm | xs
    Renders an <a> when `href` is given, otherwise a <button>.
--}}
@props(['variant' => 'default', 'size' => 'md', 'href' => null, 'icon' => null, 'type' => 'button', 'active' => false])
@php
    $variants = [
        'default' => 'bg-white text-[#333] border-[#ccc] hover:bg-[#e6e6e6] hover:border-[#adadad]',
        'primary' => 'bg-[#2C8EDD] text-white border-[#2081d1] hover:bg-[#1f72b9] hover:border-[#195d97]',
        'success' => 'bg-[#5cb85c] text-white border-[#4cae4c] hover:bg-[#449d44] hover:border-[#398439]',
        'info'    => 'bg-[#5bc0de] text-white border-[#46b8da] hover:bg-[#31b0d5] hover:border-[#269abc]',
        'warning' => 'bg-[#f0ad4e] text-white border-[#eea236] hover:bg-[#ec971f] hover:border-[#d58512]',
        'danger'  => 'bg-[#d9534f] text-white border-[#d43f3a] hover:bg-[#c9302c] hover:border-[#ac2925]',
        'link'    => 'bg-transparent text-[#2C8EDD] border-transparent hover:underline',
    ];
    $sizes = [
        'md' => 'px-[12px] py-[6px] text-[14px] leading-[1.428571429] rounded-[4px]',
        'sm' => 'px-[10px] py-[5px] text-[12px] leading-[1.5] rounded-[3px]',
        'xs' => 'px-[5px] py-[1px] text-[12px] leading-[1.5] rounded-[3px]',
    ];
    $classes = [
        'btn btn-' . $variant,
        'inline-flex items-center justify-center gap-1 border font-normal whitespace-nowrap select-none cursor-pointer no-underline align-middle transition-colors disabled:cursor-not-allowed disabled:opacity-65',
        $variants[$variant] ?? $variants['default'],
        $sizes[$size] ?? $sizes['md'],
        'active shadow-[inset_0_3px_5px_rgba(0,0,0,.125)]' => $active,
    ];
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>@if ($icon)<x-core::legacy.icon :name="$icon" />@endif{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>@if ($icon)<x-core::legacy.icon :name="$icon" />@endif{{ $slot }}</button>
@endif
