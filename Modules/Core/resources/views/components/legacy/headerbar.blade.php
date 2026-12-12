{{--
    v1 "#headerbar": page title on the left, `.headerbar-item.pull-right` blocks on the right.
    v1 floated the items right, so the FIRST item in the markup ends up right-most; the
    reversed flex row below preserves that order so ported views keep their original markup order.
--}}
@props(['title' => null])
<div id="headerbar" {{ $attributes->class(['flex min-h-[47px] flex-wrap items-center gap-x-[10px] gap-y-1 border-b border-[#ddd] bg-white px-[15px] py-[8px]']) }}>
    <h1 class="headerbar-title my-[5px] mr-auto inline-block text-[14px] font-medium leading-[1.5] text-[#333]">{{ $heading ?? $title }}</h1>
    <div class="flex flex-row-reverse flex-wrap items-center gap-[10px]">
        {{ $slot }}
    </div>
</div>
