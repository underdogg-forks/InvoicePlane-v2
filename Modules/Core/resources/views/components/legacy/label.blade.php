{{--
    v1 status ".label" badges. `status` picks the v1 status colour:
    draft | sent | viewed | paid | approved | rejected | overdue | canceled | active | inactive | default
--}}
@props(['status' => 'default'])
@php
    $colors = [
        'draft' => 'bg-[#999999]', 'sent' => 'bg-[#3A87AD]', 'viewed' => 'bg-[#F89406]', 'paid' => 'bg-[#468847]',
        'approved' => 'bg-[#468847]', 'rejected' => 'bg-[#B94A48]', 'overdue' => 'bg-[#B94A48]', 'canceled' => 'bg-[#333333]',
        'active' => 'bg-[#468847]', 'inactive' => 'bg-[#B94A48]', 'default' => 'bg-[#777777]',
        'success' => 'bg-[#5cb85c]', 'info' => 'bg-[#5bc0de]', 'warning' => 'bg-[#f0ad4e]', 'danger' => 'bg-[#d9534f]', 'primary' => 'bg-[#2C8EDD]',
    ];
@endphp
<span {{ $attributes->class(['label ' . $status . ' inline-block rounded-[.25em] px-[.6em] pb-[.3em] pt-[.2em] text-center align-baseline text-[75%] font-bold leading-none whitespace-nowrap text-white', $colors[$status] ?? $colors['default']]) }}>{{ $slot }}</span>
