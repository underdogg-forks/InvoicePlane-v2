{{-- v1 ".headerbar-item.pull-right". Pass class="hidden lg:block" for v1 ".visible-lg" items. --}}
<div {{ $attributes->class(['headerbar-item']) }}>
    {{ $slot }}
</div>
