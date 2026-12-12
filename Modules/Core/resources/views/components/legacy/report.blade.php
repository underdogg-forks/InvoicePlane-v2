{{--
    v1 views/reports/*.php shell (theme css/reports.css): centred bold ".report_title" with an
    optional period line, and a full-width table whose cells have a dotted bottom border.
    v1 sent this as a PDF; here it is shown below the report options with a Print button
    (only the report itself is printed). Write plain <tr>/<th>/<td> rows in the slot.
--}}
@props(['title', 'period' => null, 'empty' => false])
<div id="report_results" {{ $attributes->class(['ip-legacy-report border-t border-[#ddd] bg-white p-[15px] print:border-0 print:p-0']) }}>
    <div class="mb-[10px] text-right print:hidden">
        <x-core::legacy.btn size="sm" icon="print" id="btn-print-report" x-data x-on:click="window.print()">
            {{ trans('ip.print') }}
        </x-core::legacy.btn>
    </div>

    <h3 class="report_title mb-[15px] text-center !text-[18px] !font-bold">
        {{ $title }}
        @if (filled($period))
            <br><small class="text-[85%] font-normal text-[#777]">{{ $period }}</small>
        @endif
    </h3>

    <table class="w-full border-separate border-spacing-[2px] text-left text-[14px] [&_.amount]:text-right [&_td]:border-b [&_td]:border-dotted [&_td]:border-black [&_td]:px-[2px] [&_td]:py-[1px] [&_th]:border-b [&_th]:border-dotted [&_th]:border-black [&_th]:px-[2px] [&_th]:py-[1px] [&_th]:font-bold">
        {{ $slot }}
    </table>

    @if ($empty)
        <p class="report-empty mt-[15px] text-center text-[#777]">{{ trans('ip.no_records') }}</p>
    @endif
</div>
