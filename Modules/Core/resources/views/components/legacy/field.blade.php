{{--
    Renders ONE field of the page's Filament form schema inside a v1 ".form-group".

    The field itself is the real Filament component (validation, live updates, searchable
    selects, repeaters, relationship handling all keep working) — only its position on the page
    is decided by the ported legacy Blade view instead of by the schema's own layout.

    Usage: <x-core::legacy.field name="company_name" />
           <x-core::legacy.field name="notes" form="form" no-margin />
--}}
@props(['name', 'form' => 'form', 'noMargin' => false])
@php
    $schema = $this->{$form};
    $component = $schema->getComponentByStatePath($name, withHidden: true);
@endphp
@if ($component)
    <div {{ $attributes->class(['form-group ip-legacy-field', 'mb-[15px]' => ! $noMargin, 'no-margin' => $noMargin])->merge(['data-field' => $name]) }}>
        {!! $component->toSchemaHtml() !!}
    </div>
@elseif (app()->hasDebugModeEnabled())
    <div class="form-group mb-[15px] text-[12px] text-[#a94442]" data-field-missing="{{ $name }}">[legacy.field: "{{ $name }}" is not in the {{ $form }} schema]</div>
@endif
