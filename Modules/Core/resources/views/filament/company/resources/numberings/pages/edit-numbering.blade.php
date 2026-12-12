{{--
    Port of InvoicePlane v1.7.3 application/modules/invoice_groups/views/form.php
    Page class: Modules\Core\Filament\Company\Resources\Numberings\Pages\EditNumbering
    (v2 "Numbering" = v1 "invoice group"; the company panel only edits — schemes are created by admins.)

    Every input is the resource's own Filament form field (NumberingForm) in v1's order:
    v1 invoice_group_name -> name, invoice_group_identifier_format -> format,
    invoice_group_next_id -> next_id, invoice_group_left_pad -> left_pad.
    v2-only `type` and `prefix` (both read-only for company users) sit next to name / format.
    The v1 "template tags" select inserts a v2 format token into the format field
    (v1's "id" tag is v2's "number" token; "prefix" is v2-only).
--}}
@php
    $resource = static::getResource();
    $token = static fn (string $name): string => '{' . '{' . $name . '}' . '}';
    $formatTags = [
        $token('number') => trans('ip.id'),
        $token('prefix') => trans('ip.prefix'),
        $token('year')   => trans('ip.current_year'),
        $token('yy')     => trans('ip.current_yy'),
        $token('month')  => trans('ip.current_month'),
        $token('day')    => trans('ip.current_day'),
    ];
@endphp
<x-core::legacy.page>
    <x-core::legacy.form submit="save">

        <x-core::legacy.headerbar :title="trans('ip.invoice_group_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="6" class="lg:col-start-4">

                    <x-core::legacy.alerts />

                    <x-core::legacy.field name="name" />

                    <x-core::legacy.field name="type" />

                    <x-core::legacy.field name="prefix" />

                    {{-- The schema's click-to-insert token buttons go on their own row below the input. --}}
                    <x-core::legacy.field name="format"
                                          class="taggable [&_.fi-input-wrp]:flex-wrap [&_.fi-input-wrp-content-ctn]:basis-full [&_.fi-input-wrp-suffix]:basis-full [&_.fi-input-wrp-suffix]:border-t [&_.fi-input-wrp-suffix]:border-[#ccc] [&_.fi-input-wrp-suffix]:py-[4px]" />

                    <x-core::legacy.field name="next_id" />

                    <x-core::legacy.field name="left_pad" />

                    <hr class="my-[20px] border-t border-[#eee]">

                    <x-core::legacy.form-group :label="trans('ip.identifier_format_template_tags')" for="tags_client" no-margin
                                               x-data="{
                                                   insert(tag) {
                                                       const el = this.$root.closest('form').querySelector('.taggable input');
                                                       if (! el || el.disabled || el.readOnly) { return }
                                                       let start = el.value.length, end = el.value.length;
                                                       try { start = el.selectionStart ?? start; end = el.selectionEnd ?? start } catch (error) {}
                                                       el.value = el.value.slice(0, start) + tag + el.value.slice(end);
                                                       el.dispatchEvent(new Event('input', { bubbles: true }));
                                                       el.dispatchEvent(new Event('change', { bubbles: true }));
                                                       el.focus();
                                                       try { el.setSelectionRange(start + tag.length, start + tag.length) } catch (error) {}
                                                   },
                                               }">

                        <p class="small mb-[10px] text-[85%]">{!! trans('ip.identifier_format_template_tags_instructions') !!}</p>

                        <x-core::legacy.input as="select" id="tags_client" class="tag-select !bg-white"
                                              x-init="$el.selectedIndex = -1"
                                              x-on:change="insert($event.target.value); $event.target.selectedIndex = -1">
                            @foreach ($formatTags as $tag => $label)
                                <option value="{{ $tag }}">{{ $label }}</option>
                            @endforeach
                        </x-core::legacy.input>

                    </x-core::legacy.form-group>

                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
