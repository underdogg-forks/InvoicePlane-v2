{{--
    Bootstrap 3 ".panel.panel-default".
    - `heading` prop for a plain text heading, or the named `heading` slot for rich headings.
    - `flush` removes the body padding (v1 ".panel-body.table-content").
    - `noMargin` is v1 ".no-margin".
--}}
@props(['heading' => null, 'flush' => false, 'noMargin' => false, 'bodyClass' => '', 'footer' => null])
<div {{ $attributes->class(['panel panel-default rounded-[4px] border border-[#ddd] bg-white shadow-[0_1px_1px_rgba(0,0,0,.05)]', 'mb-[20px]' => ! $noMargin, 'no-margin' => $noMargin]) }}>
    @if ($heading !== null && $heading !== '')
        <div class="panel-heading flex flex-wrap items-center justify-between gap-2 rounded-t-[3px] border-b border-[#ddd] bg-[#f5f5f5] px-[15px] py-[10px] text-[14px] text-[#333]">
            {{ $heading }}
        </div>
    @endif
    <div @class(['panel-body', 'table-content p-0' => $flush, 'p-[15px]' => ! $flush, $bodyClass])>
        {{ $slot }}
    </div>
    @if ($footer)
        <div class="panel-footer rounded-b-[3px] border-t border-[#ddd] bg-[#f5f5f5] px-[15px] py-[10px]">
            {{ $footer }}
        </div>
    @endif
</div>
