{{--
    Bootstrap 3 ".table-responsive > table.table" in Tailwind. Write plain <thead>/<tbody>/<tr>/<th>/<td>
    inside; the cell styling is applied from here so ported views keep the v1 table markup.
    striped / hover / bordered / condensed mirror the BS3 modifier classes. Add class "amount" to
    right-aligned money cells (v1 ".amount").
--}}
@props(['striped' => false, 'hover' => false, 'bordered' => false, 'condensed' => false, 'noMargin' => false, 'responsive' => true])
@php
    $classes = [
        'table w-full max-w-full border-collapse text-left text-[13px] text-[#333]',
        'mb-[15px]' => ! $noMargin, 'no-margin mb-0' => $noMargin,
        '[&_th]:text-left [&_th]:font-bold [&_th]:align-bottom [&_td]:align-middle',
        '[&_thead_th]:border-b-2 [&_thead_th]:border-[#ddd] [&_tbody_td]:border-t [&_tbody_td]:border-[#ddd] [&_tbody_th]:border-t [&_tbody_th]:border-[#ddd] [&_tfoot_td]:border-t [&_tfoot_td]:border-[#ddd]',
        '[&_th]:p-[8px] [&_td]:p-[8px] [&_th]:leading-[1.428571429] [&_td]:leading-[1.428571429]' => ! $condensed,
        'table-condensed [&_th]:p-[5px] [&_td]:p-[5px]' => $condensed,
        'table-striped [&>tbody>tr:nth-of-type(odd)]:bg-[#f9f9f9]' => $striped,
        'table-hover [&>tbody>tr:hover]:bg-[#f5f5f5]' => $hover,
        'table-bordered border border-[#ddd] [&_th]:border [&_th]:border-[#ddd] [&_td]:border [&_td]:border-[#ddd]' => $bordered,
        '[&_.amount]:text-right [&_.td-amount]:text-right [&_a]:text-[#2C8EDD] [&_a:hover]:underline',
    ];
@endphp
@if ($responsive)
    <div class="table-responsive min-h-[.01%] overflow-x-auto">
        <table {{ $attributes->class($classes) }}>{{ $slot }}</table>
    </div>
@else
    <table {{ $attributes->class($classes) }}>{{ $slot }}</table>
@endif
