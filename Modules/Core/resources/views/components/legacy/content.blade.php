{{-- v1 "#content" (15px padding) — pass `table` for v1 "#content.table-content" (no padding). --}}
@props(['table' => false])
<div id="content" {{ $attributes->class(['max-w-full bg-white', 'table-content p-0' => $table, 'p-[15px]' => ! $table]) }}>
    {{ $slot }}
</div>
