{{-- Bootstrap 3 ".btn-group": joined buttons with shared borders. --}}
<div {{ $attributes->class(['btn-group inline-flex align-middle [&>*]:rounded-none [&>*+*]:-ml-px [&>*:first-child]:rounded-l-[3px] [&>*:last-child]:rounded-r-[3px] [&>*:hover]:z-10 [&>*]:relative']) }}>
    {{ $slot }}
</div>
