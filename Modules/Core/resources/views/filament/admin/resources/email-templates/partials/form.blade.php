{{--
    Port of InvoicePlane v1.7.3 application/modules/email_templates/views/form.php, including
    email_templates/views/template-tags.php and template-tags-invoices.php (the tag panel).
    Shared by the create and edit pages (v1 used one form view for both).

    $submit: Livewire method that persists the form ("create" / "save").
    Every input is the resource's own Filament form field (EmailTemplateForm), in v1's order:
    title, type, from name, from e-mail, cc, bcc, subject, body (+ v1's HTML-tag buttons and
    preview panel) and the template-tags panel.
    Not shown: v1 "PDF template" (no v2 column). v1's type radios are v2's type select.
    The tag panel lists v2's template variables (EmailTemplateVariableResolver::variables())
    instead of v1's client / user / invoice / quote / SUMEX tag groups, which v2 does not resolve.
--}}
@php
    use Modules\Core\Services\EmailTemplateVariableResolver;

    $resource = static::getResource();
    $variables = app(EmailTemplateVariableResolver::class)->variables();
    $htmlTags = [
        [['text-paragraph', '<p>', '</p>', '¶'], ['text-linebreak', '<br>', '', '<br>'], ['text-bold', '<b>', '</b>', 'B'], ['text-italic', '<em>', '</em>', 'I']],
        [['text-h1', '<h1>', '</h1>', 'H1'], ['text-h2', '<h2>', '</h2>', 'H2'], ['text-h3', '<h3>', '</h3>', 'H3'], ['text-h4', '<h4>', '</h4>', 'H4']],
        [['text-code', '<code>', '</code>', '</>'], ['text-hr', '<hr/>', '', '<hr/>'], ['text-css', '<style></style>', '', 'CSS']],
    ];
@endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.email_template_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="8" class="lg:col-start-3">

                    <x-core::legacy.field name="title" />
                    <x-core::legacy.field name="type" />

                    <hr class="my-[20px] border-t border-[#eee]">

                    <x-core::legacy.field name="from_name" />
                    <x-core::legacy.field name="from_email" />
                    <x-core::legacy.field name="cc" />
                    <x-core::legacy.field name="bcc" />
                    <x-core::legacy.field name="subject" />

                    <hr class="my-[20px] border-t border-[#eee]">

                    {{-- v1 html-tag buttons / tag selects write into the body textarea; the preview re-reads it. --}}
                    <x-core::legacy.row
                        x-data="{
                            preview: '',
                            body() { return $root.querySelector('[data-field=body] textarea') },
                            refresh() { this.preview = this.body()?.value ?? '' },
                            insert(open, close = '') {
                                const el = this.body();
                                if (! el) { return }
                                const start = el.selectionStart ?? el.value.length;
                                const end = el.selectionEnd ?? el.value.length;
                                el.value = el.value.slice(0, start) + open + el.value.slice(start, end) + close + el.value.slice(end);
                                el.dispatchEvent(new Event('input', { bubbles: true }));
                                el.focus();
                                this.refresh();
                            },
                        }"
                        x-init="$nextTick(() => refresh())">
                        <x-core::legacy.col xs="12" md="6" x-on:input.debounce.300ms="refresh()">

                            <div class="mb-[5px] flex flex-wrap gap-[4px]">
                                @foreach ($htmlTags as $group)
                                    <x-core::legacy.btn-group class="html-tags btn-group-sm">
                                        @foreach ($group as [$type, $open, $close, $label])
                                            <x-core::legacy.btn size="sm" class="html-tag" data-tag-type="{{ $type }}"
                                                                x-on:click="insert({{ \Illuminate\Support\Js::from($open) }}, {{ \Illuminate\Support\Js::from($close) }})">{{ $label }}</x-core::legacy.btn>
                                        @endforeach
                                    </x-core::legacy.btn-group>
                                @endforeach
                            </div>

                            <x-core::legacy.field name="body" class="email-template-body" />

                            <x-core::legacy.panel>
                                <x-slot:heading>
                                    {{ trans('ip.preview') }}
                                    <span id="email-template-preview-reload" class="pull-right cursor-pointer" x-on:click="refresh()">
                                        <x-core::legacy.icon name="refresh" />
                                    </span>
                                </x-slot:heading>

                                <iframe id="email-template-preview" sandbox="" class="h-[200px] w-full border-0" x-bind:srcdoc="preview"></iframe>
                            </x-core::legacy.panel>

                        </x-core::legacy.col>
                        <x-core::legacy.col xs="12" md="6">

                            <x-core::legacy.panel :heading="trans('ip.email_template_tags')">
                                <p class="small mb-[10px] text-[12px]">{{ trans('ip.email_template_tags_instructions') }}</p>

                                <x-core::legacy.form-group :label="trans('ip.available_variables')" for="tags_client" no-margin>
                                    <x-core::legacy.input as="select" id="tags_client" class="tag-select !bg-white"
                                                          x-on:change="if ($event.target.value) { insert($event.target.value); $event.target.value = ''; }">
                                        <option value=""></option>
                                        @foreach ($variables as $tag => $description)
                                            <option value="{{ $tag }}">{{ $tag }} — {{ $description }}</option>
                                        @endforeach
                                    </x-core::legacy.input>
                                </x-core::legacy.form-group>
                            </x-core::legacy.panel>

                        </x-core::legacy.col>
                    </x-core::legacy.row>

                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
