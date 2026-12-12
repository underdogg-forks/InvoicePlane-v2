{{--
    v2-only resource (note templates did not exist in v1) in the v1 form layout, modelled on
    InvoicePlane v1.7.3 application/modules/email_templates/views/form.php (centred 8-column form:
    title on top, body below).
    Page classes: …\NoteTemplates\Pages\{CreateNoteTemplate,EditNoteTemplate}

    $submit: Livewire method that persists the form ("create" / "save").
    Both inputs are the resource's own Filament form fields (NoteTemplateForm).
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.note_template_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">

                    <x-core::legacy.field name="template_title" />

                    <hr class="my-[20px] border-t border-[#eee]">

                    <x-core::legacy.field name="template_body" no-margin />

                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
