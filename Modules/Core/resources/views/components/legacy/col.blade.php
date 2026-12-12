{{--
    Bootstrap 3 column. Breakpoints: xs = base, sm = sm (>=768 in BS3 -> Tailwind md), md -> lg, lg -> xl.
    Usage: <x-core::legacy.col xs="12" sm="6" lg="4">
--}}
@props(['xs' => 12, 'sm' => null, 'md' => null, 'lg' => null])
@php
    $span = [1 => 'col-span-1', 2 => 'col-span-2', 3 => 'col-span-3', 4 => 'col-span-4', 5 => 'col-span-5', 6 => 'col-span-6', 7 => 'col-span-7', 8 => 'col-span-8', 9 => 'col-span-9', 10 => 'col-span-10', 11 => 'col-span-11', 12 => 'col-span-12'];
    $smSpan = [1 => 'md:col-span-1', 2 => 'md:col-span-2', 3 => 'md:col-span-3', 4 => 'md:col-span-4', 5 => 'md:col-span-5', 6 => 'md:col-span-6', 7 => 'md:col-span-7', 8 => 'md:col-span-8', 9 => 'md:col-span-9', 10 => 'md:col-span-10', 11 => 'md:col-span-11', 12 => 'md:col-span-12'];
    $mdSpan = [1 => 'lg:col-span-1', 2 => 'lg:col-span-2', 3 => 'lg:col-span-3', 4 => 'lg:col-span-4', 5 => 'lg:col-span-5', 6 => 'lg:col-span-6', 7 => 'lg:col-span-7', 8 => 'lg:col-span-8', 9 => 'lg:col-span-9', 10 => 'lg:col-span-10', 11 => 'lg:col-span-11', 12 => 'lg:col-span-12'];
    $lgSpan = [1 => 'xl:col-span-1', 2 => 'xl:col-span-2', 3 => 'xl:col-span-3', 4 => 'xl:col-span-4', 5 => 'xl:col-span-5', 6 => 'xl:col-span-6', 7 => 'xl:col-span-7', 8 => 'xl:col-span-8', 9 => 'xl:col-span-9', 10 => 'xl:col-span-10', 11 => 'xl:col-span-11', 12 => 'xl:col-span-12'];
@endphp
<div {{ $attributes->class([$span[(int) $xs] ?? 'col-span-12', $sm ? $smSpan[(int) $sm] : null, $md ? $mdSpan[(int) $md] : null, $lg ? $lgSpan[(int) $lg] : null, 'min-w-0']) }}>
    {{ $slot }}
</div>
