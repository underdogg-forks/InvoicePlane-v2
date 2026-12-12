{{--
    v1 layout/header_buttons.php: the Save / Cancel pair shown in the headerbar of every form.
    Save submits the surrounding <form wire:submit="...">; Cancel goes back to `cancelUrl`
    (or browser history, exactly like v1, when no URL is given).
--}}
@props(['hideSubmit' => false, 'hideCancel' => false, 'cancelUrl' => null, 'submitLabel' => null])
<x-core::legacy.headerbar-item>
    <x-core::legacy.btn-group class="btn-group-sm">
        @unless ($hideSubmit)
            <x-core::legacy.btn id="btn-submit" name="btn_submit" type="submit" variant="success" size="sm" icon="check"
                                wire:loading.attr="disabled" value="1">
                {{ $submitLabel ?? trans('ip.save') }}
            </x-core::legacy.btn>
        @endunless
        @unless ($hideCancel)
            @if ($cancelUrl)
                <x-core::legacy.btn id="btn-cancel" name="btn_cancel" :href="$cancelUrl" variant="danger" size="sm" icon="times">
                    {{ trans('ip.cancel') }}
                </x-core::legacy.btn>
            @else
                <x-core::legacy.btn id="btn-cancel" name="btn_cancel" variant="danger" size="sm" icon="times"
                                    onclick="window.history.back()" value="1">
                    {{ trans('ip.cancel') }}
                </x-core::legacy.btn>
            @endif
        @endunless
    </x-core::legacy.btn-group>
</x-core::legacy.headerbar-item>
