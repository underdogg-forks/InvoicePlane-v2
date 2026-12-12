{{--
    Port of InvoicePlane v1.7.3 application/modules/email_templates/views/template-tags-invoices.php
    Included by partials/template-tags.blade.php (page classes …\EmailTemplates\Pages\{Create,Edit}EmailTemplate);
    expects `$invoiceTags` (built there from EmailTemplateVariableResolver::variables()) and the
    form's Alpine `insert()`.

    Only the invoice tags v2 resolves are listed: v1 invoice_number -> document_number,
    invoice_date_created -> document_date, invoice_total -> document_total. v1's status / due date /
    subtotal / tax / paid / balance / terms / guest URL tags are not resolved by v2.
--}}
<x-core::legacy.form-group :label="trans('ip.invoices')" for="tags_invoice">
        <x-core::legacy.input as="select" id="tags_invoice" class="tag-select !bg-white"
                              x-init="$el.selectedIndex = -1"
                              x-on:change="insert($event.target.value); $event.target.selectedIndex = -1">
            @foreach ($invoiceTags as $group => $options)
                @if (is_string($group))
                    <optgroup label="{{ $group }}">
                        @foreach ($options as $tag => $label)
                            <option value="{{ $tag }}">{{ $label }}</option>
                        @endforeach
                    </optgroup>
                @else
                    @foreach ($options as $tag => $label)
                        <option value="{{ $tag }}">{{ $label }}</option>
                    @endforeach
                @endif
            @endforeach
        </x-core::legacy.input>
</x-core::legacy.form-group>
