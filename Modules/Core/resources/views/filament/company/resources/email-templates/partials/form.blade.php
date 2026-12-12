{{--
    Port of InvoicePlane v1.7.3 application/modules/email_templates/views/form.php
    Shared by the create and edit pages (v1 used one form view for both).
    Page classes: …\EmailTemplates\Pages\{CreateEmailTemplate,EditEmailTemplate}

    $submit: Livewire method that persists the form ("create" / "save").
    Every input is the resource's own Filament form field (EmailTemplateForm) in v1's order.
    - v1 "type" radios (invoice / quote) are v2's `type` select (EmailTemplateType).
    - v1 "PDF template" has no v2 column and is not shown.
    - The v1 HTML-tag buttons, the preview and the "template tags" panel are client-side
      helpers (Alpine): a tag is inserted into the text field that was focused last
      (v1 ".taggable"), falling back to the body.
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.email_template_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <div class="email-template-form"
                 x-data="{
                    target: null,
                    preview: '',
                    body() { return this.$root.querySelector('.email-template-body textarea') },
                    remember(event) {
                        if (event.target.matches('.taggable input, .taggable textarea')) { this.target = event.target }
                    },
                    insert(before, after = '', el = null) {
                        el = el ?? this.target ?? this.body();
                        if (! el) { return }
                        let start = el.value.length, end = el.value.length;
                        try { start = el.selectionStart ?? start; end = el.selectionEnd ?? start } catch (error) {}
                        const selected = el.value.slice(start, end);
                        el.value = el.value.slice(0, start) + before + selected + after + el.value.slice(end);
                        el.dispatchEvent(new Event('input', { bubbles: true }));
                        el.dispatchEvent(new Event('change', { bubbles: true }));
                        el.focus();
                        try { el.setSelectionRange(start + before.length, start + before.length + selected.length) } catch (error) {}
                        this.refresh();
                    },
                    wrap(name) { this.insert('<' + name + '>', '</' + name + '>', this.body()) },
                    single(name) { this.insert('<' + name + '>', '', this.body()) },
                    refresh() { this.preview = this.body()?.value ?? '' },
                 }"
                 x-effect="preview = $wire.data?.body ?? ''"
                 x-on:focusin="remember($event)">
            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">

                    <x-core::legacy.field name="title" />

                    <x-core::legacy.field name="type" />

                    <hr class="my-[20px] border-t border-[#eee]">

                    <x-core::legacy.field name="from_name" class="taggable" />

                    <x-core::legacy.field name="from_email" class="taggable" />

                    <x-core::legacy.field name="cc" class="taggable" />

                    <x-core::legacy.field name="bcc" class="taggable" />

                    <x-core::legacy.field name="subject" class="taggable" />

                    <hr class="my-[20px] border-t border-[#eee]">

                    <x-core::legacy.row>
                        <x-core::legacy.col xs="12" md="6">

                            <div class="mb-[5px] flex flex-wrap gap-[4px]">
                                <x-core::legacy.btn-group class="html-tags btn-group-sm">
                                    <x-core::legacy.btn size="sm" class="html-tag" data-tag-type="text-paragraph" title="&lt;p&gt;"
                                                        x-on:click="wrap('p')">&para;</x-core::legacy.btn>
                                    <x-core::legacy.btn size="sm" class="html-tag" data-tag-type="text-linebreak"
                                                        x-on:click="single('br')">&lt;br&gt;</x-core::legacy.btn>
                                    <x-core::legacy.btn size="sm" class="html-tag font-bold" data-tag-type="text-bold" title="&lt;b&gt;"
                                                        x-on:click="wrap('b')">B</x-core::legacy.btn>
                                    <x-core::legacy.btn size="sm" class="html-tag italic" data-tag-type="text-italic" title="&lt;em&gt;"
                                                        x-on:click="wrap('em')">I</x-core::legacy.btn>
                                </x-core::legacy.btn-group>
                                <x-core::legacy.btn-group class="html-tags btn-group-sm">
                                    @foreach (['h1', 'h2', 'h3', 'h4'] as $heading)
                                        <x-core::legacy.btn size="sm" class="html-tag" data-tag-type="text-{{ $heading }}"
                                                            x-on:click="wrap('{{ $heading }}')">{{ mb_strtoupper($heading) }}</x-core::legacy.btn>
                                    @endforeach
                                </x-core::legacy.btn-group>
                                <x-core::legacy.btn-group class="html-tags btn-group-sm">
                                    <x-core::legacy.btn size="sm" icon="code" class="html-tag" data-tag-type="text-code" title="&lt;code&gt;"
                                                        x-on:click="wrap('code')" />
                                    <x-core::legacy.btn size="sm" class="html-tag" data-tag-type="text-hr"
                                                        x-on:click="single('hr/')">&lt;hr/&gt;</x-core::legacy.btn>
                                    <x-core::legacy.btn size="sm" class="html-tag" data-tag-type="text-css"
                                                        x-on:click="wrap('style')">CSS</x-core::legacy.btn>
                                </x-core::legacy.btn-group>
                            </div>

                            <x-core::legacy.field name="body" class="email-template-body taggable" />

                            <x-core::legacy.panel>
                                <x-slot:heading>
                                    {{ trans('ip.preview') }}
                                    <span id="email-template-preview-reload" class="cursor-pointer" x-on:click="refresh()">
                                        <x-core::legacy.icon name="refresh" />
                                    </span>
                                </x-slot:heading>
                                <iframe id="email-template-preview" sandbox class="h-[200px] w-full border-0"
                                        x-bind:srcdoc="preview"></iframe>
                            </x-core::legacy.panel>

                        </x-core::legacy.col>
                        <x-core::legacy.col xs="12" md="6">

                            @include('core::filament.company.resources.email-templates.partials.template-tags')

                        </x-core::legacy.col>
                    </x-core::legacy.row>

                </x-core::legacy.col>
            </x-core::legacy.row>
            </div>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
