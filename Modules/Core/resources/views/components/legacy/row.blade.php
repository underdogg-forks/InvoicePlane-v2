{{-- Bootstrap 3 ".row": 12-column grid with the 30px gutter. Children use <x-core::legacy.col>. --}}
<div {{ $attributes->class(['row grid grid-cols-12 gap-x-[30px]']) }}>
    {{ $slot }}
</div>
