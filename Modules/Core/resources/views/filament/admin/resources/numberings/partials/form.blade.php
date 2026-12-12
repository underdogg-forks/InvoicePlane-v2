{{--
    Port of InvoicePlane v1.7.3 application/modules/invoice_groups/views/form.php
    Shared by the create and edit pages (v1 used one form view for both).

    $submit: Livewire method that persists the form ("create" / "save").
    Every input is the resource's own Filament form field (NumberingForm). v1 fields: name,
    identifier format (v2 "format"), next id, left pad, then the template-tag select.
    v2-only fields: company and type (first, both required and type pre-fills the prefix),
    prefix and group identifier format (after the v1 fields).
    The v1 ".tag-select" appends the chosen tag to the identifier format; the tags are v2's
    (Numbering::availableTags()).
--}}
@php
    use Modules\Core\Models\Numbering;

    $resource = static::getResource();
@endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.invoice_group_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="6" class="lg:col-start-4">

                    <x-core::legacy.alerts />

                    <x-core::legacy.field name="company_id" />
                    <x-core::legacy.field name="type" />
                    <x-core::legacy.field name="name" />
                    <x-core::legacy.field name="format" />
                    <x-core::legacy.field name="next_id" />
                    <x-core::legacy.field name="left_pad" />
                    <x-core::legacy.field name="prefix" />
                    <x-core::legacy.field name="group_identifier_format" />

                    <hr class="my-[20px] border-t border-[#eee]">

                    <x-core::legacy.form-group :label="trans('ip.identifier_format_template_tags')" for="tags_client" no-margin class="no-margin">
                        <p class="small mb-[10px] text-[12px]">{!! trans('ip.identifier_format_template_tags_instructions') !!}</p>

                        <x-core::legacy.input as="select" id="tags_client" class="tag-select !bg-white"
                                              x-data x-on:change="if ($event.target.value) { $wire.set('data.format', ($wire.get('data.format') ?? '') + $event.target.value); $event.target.value = ''; }">
                            <option value=""></option>
                            @foreach (Numbering::availableTags() as $tag => $label)
                                <option value="{{ $tag }}">{{ $label }} — {{ $tag }}</option>
                            @endforeach
                        </x-core::legacy.input>
                    </x-core::legacy.form-group>

                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
