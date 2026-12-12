{{--
    Bootstrap 3 ".form-group": label stacked above the control.
    For plain (non-Filament) controls. For Filament schema fields use <x-core::legacy.field>.
--}}
@props(['label' => null, 'for' => null, 'noMargin' => false, 'error' => null])
<div {{ $attributes->class(['form-group', 'mb-[15px]' => ! $noMargin, 'has-error' => $error && $errors->has($error)]) }}>
    @if ($label)
        <label @if ($for) for="{{ $for }}" @endif class="mb-[5px] inline-block max-w-full text-[14px] font-normal text-[#333]">{{ $label }}</label>
    @endif
    <div class="controls">
        {{ $slot }}
    </div>
    @if ($error)
        @error($error)
            <span class="help-block mt-[5px] block text-[12px] text-[#a94442]">{{ $message }}</span>
        @enderror
    @endif
</div>
