{{--
    Port of InvoicePlane v1.7.3 application/modules/email_templates/views/template-tags.php
    Included by partials/form.blade.php (page classes …\EmailTemplates\Pages\{Create,Edit}EmailTemplate);
    needs that form's Alpine scope (`insert()`).

    v1 offered every ip_clients / ip_users / ip_invoices / ip_quotes column as a tag. v2 only
    resolves the variables of Modules\Core\Services\EmailTemplateVariableResolver::variables(),
    so each v1 select lists just the resolvable ones, in v1's groups:
      Client   -> client_name; "Contact information": invoicing_contact_name / invoicing_contact_email
      User     -> company_name            (v1 "user_company")
      Invoices -> see template-tags-invoices  (document_number / document_date / document_total)
      Quotes   -> the same document variables (they resolve against the quote when a quote is sent)
    v1 SUMEX and custom-field tags have no v2 counterpart. A resolver variable that is not
    mapped below is appended to the Client select so the list can never hide one.
    Unlike v1 the Invoices / Quotes selects are not toggled by the template type: v2's
    template type is not an invoice / quote switch.
--}}
@php
    $variables = app(\Modules\Core\Services\EmailTemplateVariableResolver::class)->variables();
    $tagName = static fn (string $name): string => '{' . '{' . $name . '}' . '}';
    // Keeps only the tags the resolver really knows; drops empty groups.
    $resolvable = static function (array $groups) use ($variables): array {
        $groups = array_map(static fn (array $options): array => array_intersect_key($options, $variables), $groups);

        return array_filter($groups);
    };

    $clientTags = $resolvable([
        [$tagName('client_name') => trans('ip.client_name')],
        trans('ip.contact_information') => [
            $tagName('invoicing_contact_name')  => trans('ip.contact') . ' (' . trans('ip.invoicing') . ')',
            $tagName('invoicing_contact_email') => trans('ip.email') . ' (' . trans('ip.invoicing') . ')',
        ],
    ]);
    $userTags = $resolvable([
        [$tagName('company_name') => trans('ip.company')],
    ]);
    $invoiceTags = $resolvable([
        [$tagName('document_number') => trans('ip.id')],
        trans('ip.invoice_dates')   => [$tagName('document_date') => trans('ip.invoice_date')],
        trans('ip.invoice_amounts') => [$tagName('document_total') => trans('ip.total')],
    ]);
    $quoteTags = $resolvable([
        [$tagName('document_number') => trans('ip.id')],
        trans('ip.quote_dates')   => [$tagName('document_date') => trans('ip.quote_date')],
        trans('ip.quote_amounts') => [$tagName('document_total') => trans('ip.total')],
    ]);

    $mapped   = array_merge([], ...array_values(array_merge(array_values($clientTags), array_values($userTags), array_values($invoiceTags))));
    $unmapped = array_diff_key($variables, $mapped);
    if ($unmapped !== []) {
        $clientTags[trans('ip.extra_information')] = $unmapped;
    }
@endphp
<x-core::legacy.panel :heading="trans('ip.email_template_tags')">

    <p class="small mb-[10px] text-[85%]">{{ trans('ip.email_template_tags_instructions') }}</p>

    <x-core::legacy.form-group :label="trans('ip.client')" for="tags_client">
        <x-core::legacy.input as="select" id="tags_client" class="tag-select !bg-white"
                              x-init="$el.selectedIndex = -1"
                              x-on:change="insert($event.target.value); $event.target.selectedIndex = -1">
            @foreach ($clientTags as $group => $options)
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

    <x-core::legacy.form-group :label="trans('ip.user')" for="tags_user">
        <x-core::legacy.input as="select" id="tags_user" class="tag-select !bg-white"
                              x-init="$el.selectedIndex = -1"
                              x-on:change="insert($event.target.value); $event.target.selectedIndex = -1">
            @foreach ($userTags as $group => $options)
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

    @include('core::filament.company.resources.email-templates.partials.template-tags-invoices')

    <x-core::legacy.form-group :label="trans('ip.quotes')" for="tags_quote" no-margin>
        <x-core::legacy.input as="select" id="tags_quote" class="tag-select !bg-white"
                              x-init="$el.selectedIndex = -1"
                              x-on:change="insert($event.target.value); $event.target.selectedIndex = -1">
            @foreach ($quoteTags as $group => $options)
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

</x-core::legacy.panel>
