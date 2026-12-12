{{-- Bootstrap 3 ".form-control" for plain inputs / selects / textareas (use `as="select"` or `as="textarea"`). --}}
@props(['as' => 'input', 'size' => 'md'])
@php
    $classes = [
        'form-control block w-full border border-[#ccc] bg-white text-[#555] shadow-[inset_0_1px_1px_rgba(0,0,0,.075)] transition-colors placeholder:text-[#999] focus:border-[#66afe9] focus:outline-none focus:ring-0 focus:shadow-[inset_0_1px_1px_rgba(0,0,0,.075),0_0_8px_rgba(102,175,233,.6)] disabled:cursor-not-allowed disabled:bg-[#eee] read-only:bg-[#eee]',
        'h-[34px] rounded-[4px] px-[12px] py-[6px] text-[14px] leading-[1.428571429]' => $size === 'md' && $as !== 'textarea',
        'h-[30px] rounded-[3px] px-[10px] py-[5px] text-[12px] leading-[1.5]' => $size === 'sm' && $as !== 'textarea',
        'rounded-[4px] px-[12px] py-[6px] text-[14px] leading-[1.428571429] resize-y' => $as === 'textarea',
    ];
@endphp
@if ($as === 'select')
    <select {{ $attributes->class($classes) }}>{{ $slot }}</select>
@elseif ($as === 'textarea')
    <textarea {{ $attributes->class($classes) }}>{{ $slot }}</textarea>
@else
    <input {{ $attributes->merge(['type' => 'text'])->class($classes) }}>
@endif
