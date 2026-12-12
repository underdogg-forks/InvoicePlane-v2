{{--
    Port of InvoicePlane v1.7.3 application/modules/quotes/views/partial_quote_table.php
    Used by: ListQuotes (pages/list-quotes) and, embedded, by the client view page's "Quotes" tab.

    $records:  iterable<Modules\Quotes\Models\Quote>
    $embedded: true when rendered outside the quote list page — then only links are used
               (no Filament table actions, no `$this->` table calls).

    v1 options: Edit / Download PDF / Send email / Delete. They map to the quote table's own
    Filament actions ("download pdf", "email_quote", "delete"), so permissions, the email modal
    and the delete confirmation are Filament's. The working v2-only actions (copy quote,
    quote to invoice) are appended to the dropdown.
--}}
@php
    use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
    use Modules\Core\Enums\Permission;
    use Modules\Core\Support\LegacyFormat;
    use Modules\Quotes\Enums\QuoteStatus;
    use Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource;
    use Modules\Quotes\Services\QuoteService;

    $embedded = $embedded ?? false;
    $user = auth()->user();
@endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.status') }}</th>
        <th>{{ trans('ip.quote') }}</th>
        <th>{{ trans('ip.created') }}</th>
        <th>{{ trans('ip.due_date') }}</th>
        <th>{{ trans('ip.client_name') }}</th>
        <th class="amount last">{{ trans('ip.amount') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $quote)
        @php
            $editUrl = QuoteResource::canEdit($quote) ? QuoteResource::getUrl('edit', ['record' => $quote]) : null;
        @endphp
        <tr wire:key="quote-row-{{ $quote->getKey() }}">
            <td>
                <x-core::legacy.label :status="LegacyFormat::enumValue($quote->quote_status)">
                    {{ LegacyFormat::enumLabel($quote->quote_status) }}
                </x-core::legacy.label>
            </td>
            <td>
                @if ($editUrl)
                    <a href="{{ $editUrl }}" title="{{ trans('ip.edit') }}">{{ $quote->quote_number ?: $quote->getKey() }}</a>
                @else
                    {{ $quote->quote_number ?: $quote->getKey() }}
                @endif
            </td>
            <td>{{ LegacyFormat::date($quote->quoted_at) }}</td>
            <td>{{ LegacyFormat::date($quote->quote_expires_at) }}</td>
            <td>
                @if ($quote->prospect)
                    <a href="{{ RelationResource::getUrl('view', ['record' => $quote->prospect]) }}" title="{{ trans('ip.view_client') }}">{{ $quote->prospect->company_name }}</a>
                @endif
            </td>
            <td class="amount last">{{ LegacyFormat::currency($quote->quote_total, $quote->prospect?->currency_code) }}</td>
            <td>
                <x-core::legacy.options>
                    @if ($editUrl)
                        <x-core::legacy.options-item icon="edit" :href="$editUrl">
                            {{ trans('ip.edit') }}
                        </x-core::legacy.options-item>
                    @endif
                    @unless ($embedded)
                        @if ($user?->can(Permission::DOWNLOAD_QUOTES->value))
                            <x-core::legacy.options-item icon="print" wire:click="mountTableAction('download pdf', '{{ $quote->getKey() }}')">
                                {{ trans('ip.download_pdf') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if ($user?->can(Permission::EMAIL_QUOTES->value))
                            @if (blank(app(QuoteService::class)->resolveEmailDefaults($quote)['recipient']))
                                <x-core::legacy.options-item icon="send" disabled class="cursor-not-allowed opacity-60" title="{{ trans('ip.customer_has_no_email') }}">
                                    {{ trans('ip.send_email') }}
                                </x-core::legacy.options-item>
                            @else
                                <x-core::legacy.options-item icon="send" wire:click="mountTableAction('email_quote', '{{ $quote->getKey() }}')">
                                    {{ trans('ip.send_email') }}
                                </x-core::legacy.options-item>
                            @endif
                        @endif
                        @if ($user?->can(Permission::DUPLICATE_QUOTES->value))
                            <x-core::legacy.options-item icon="copy" wire:click="mountTableAction('duplicate', '{{ $quote->getKey() }}')">
                                {{ trans('ip.copy_quote') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if ($quote->quote_status !== QuoteStatus::CONVERTED && $user?->can(Permission::CONVERT_TO_INVOICE_QUOTES->value))
                            <x-core::legacy.options-item icon="refresh" wire:click="mountTableAction('convert_to_invoice', '{{ $quote->getKey() }}')">
                                {{ trans('ip.quote_to_invoice') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if ($user?->can(Permission::DELETE_QUOTES->value))
                            <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $quote->getKey() }}')">
                                {{ trans('ip.delete') }}
                            </x-core::legacy.options-item>
                        @endif
                    @endunless
                </x-core::legacy.options>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
