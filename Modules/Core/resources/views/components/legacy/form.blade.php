{{--
    The <form> around a ported v1 form view. Supplies the Alpine scope every Filament schema
    field needs (normally provided by the schema's own root element) so fields rendered one by
    one through <x-core::legacy.field> behave exactly as inside {{ $this->form }}.

    submit: Livewire method to call ("create" on CreateRecord pages, "save" on EditRecord pages).
--}}
@props(['submit' => 'save', 'form' => 'form'])
<form method="post" wire:submit="{{ $submit }}" {{ $attributes->class(['ip-legacy-form m-0']) }}
      x-data="filamentSchema({ livewireId: @js($this->getId()), schemaKey: @js($this->{$form}->getKey()) })"
      x-on:form-validation-error.window="handleFormValidationError"
      x-on:reset-schema-component-state.window="handleClientSideStateReset">
    {{ $slot }}
</form>
