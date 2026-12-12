{{--
    v2-only resource in the v1 form pattern (InvoicePlane v1.7.3
    application/modules/tax_rates/views/form.php): headerbar with Save / Cancel, ".form-horizontal" body.
    Shared by the create and edit pages.

    $submit: Livewire method that persists the form ("create" / "save").
    The resource's form schema (MerchantClientForm) defines no fields yet; whatever it defines is rendered
    here one per v1 ".form-group", in schema order.
--}}
@php
    $resource = static::getResource();
    $fields = array_keys($this->form->getFlatFields(withHidden: true));
@endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit" class="form-horizontal">

        <x-core::legacy.headerbar :title="trans('ip.merchant_clients')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" :hide-submit="$fields === []" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            @if ($fields === [])
                <x-core::legacy.alert type="info" no-margin>{{ trans('ip.not_yet_implemented') }}</x-core::legacy.alert>
            @else
                <x-core::legacy.row>
                    <x-core::legacy.col xs="12" sm="8">
                        @foreach ($fields as $field)
                            <x-core::legacy.field :name="$field" />
                        @endforeach
                    </x-core::legacy.col>
                </x-core::legacy.row>
            @endif

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
