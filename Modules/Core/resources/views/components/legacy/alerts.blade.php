{{--
    v1 layout/alerts.php: validation errors + flash "alert_*" messages.
    Filament notifications (toasts) remain the primary channel in v2; this renders the
    same information inline, where v1 users expect it.
--}}
@props(['withoutMargin' => false])
@php
    $types = ['success' => ['success', 'info-circle', 'bg-[#dff0d8] border-[#d6e9c6] text-[#3c763d]'],
              'info' => ['info', 'info-circle', 'bg-[#d9edf7] border-[#bce8f1] text-[#31708f]'],
              'warning' => ['warning', 'exclamation-circle', 'bg-[#fcf8e3] border-[#faebcc] text-[#8a6d3b]'],
              'error' => ['danger', 'warning', 'bg-[#f2dede] border-[#ebccd1] text-[#a94442]']];
@endphp
@if ($errors->any())
    @foreach ($errors->all() as $message)
        <div @class(['alert alert-danger rounded-[4px] border border-[#ebccd1] bg-[#f2dede] p-[15px] text-[#a94442]', 'mb-[20px]' => ! $withoutMargin, 'no-margin' => $withoutMargin])>{{ $message }}</div>
    @endforeach
@endif
@foreach ($types as $type => [$class, $icon, $colors])
    @if (session()->has('alert_' . $type))
        <div x-data="{ open: true }" x-show="open" role="alert"
             @class(['alert alert-' . $class . ' alert-dismissible relative rounded-[4px] border p-[15px] pr-[35px]', $colors, 'mb-[20px]' => ! $withoutMargin, 'no-margin' => $withoutMargin])>
            <button type="button" class="close absolute right-[15px] top-[12px] text-[21px] font-bold leading-none opacity-20 hover:opacity-50" aria-label="Close" x-on:click="open = false"><span aria-hidden="true">&times;</span></button>
            <x-core::legacy.icon :name="$icon" size="w-[18px] h-[18px]" /><span>{{ session('alert_' . $type) }}</span>
        </div>
    @endif
@endforeach
