{{-- Bootstrap 3 ".alert" (static). type: success | info | warning | danger --}}
@props(['type' => 'info', 'noMargin' => false])
@php
    $colors = ['success' => 'bg-[#dff0d8] border-[#d6e9c6] text-[#3c763d]', 'info' => 'bg-[#d9edf7] border-[#bce8f1] text-[#31708f]', 'warning' => 'bg-[#fcf8e3] border-[#faebcc] text-[#8a6d3b]', 'danger' => 'bg-[#f2dede] border-[#ebccd1] text-[#a94442]'];
@endphp
<div {{ $attributes->class(['alert alert-' . $type . ' rounded-[4px] border p-[15px]', $colors[$type] ?? $colors['info'], 'mb-[20px]' => ! $noMargin, 'no-margin' => $noMargin]) }}>
    {{ $slot }}
</div>
