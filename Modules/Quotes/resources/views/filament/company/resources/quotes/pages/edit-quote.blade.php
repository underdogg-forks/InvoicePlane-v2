{{--
    Port of InvoicePlane v1.7.3 application/modules/quotes/views/view.php
    Page class: Modules\Quotes\Filament\Company\Resources\Quotes\Pages\EditQuote

    Layout as v1: headerbar (title, "Options" dropdown, Save) / client block left, quote
    "details-box" right / item table + totals (partials/itemlist-table) / notes panel.
    Every input is the page's own Filament form field (QuoteForm) rendered in its v1 position.

    v1 -> v2 mapping
      Options: download_pdf, send_email, quote_to_invoice, copy_quote, delete are the page's
               header actions (v1 modal_copy_quote / modal_quote_to_invoice / modal_delete_quote
               are their Filament modals). "Add quote tax" (modal_add_quote_tax, legacy
               calculation only) is omitted: v2 has no per-quote tax rates.
      Client:  v1 "change client" pencil (modal) -> reveals the form's own client select.
      Details: quote_number, quote_date_created -> quoted_at, quote_date_expires ->
               quote_expires_at, quote_status_id -> quote_status. quote_password is shown
               read-only (v2 only stores it on create). Guest URL -> v2 guest quote route.
               v2-only fields (numbering, client reference, work order) sit in the details box.
      Omitted (no v2 counterpart): "change user", e-invoice badge, attachments dropzone,
               custom fields panels.
--}}
@php
    use Modules\Clients\Enums\CommunicationType;
    use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
    use Modules\Core\Enums\Permission;
    use Modules\Core\Support\LegacyFormat;
    use Modules\Quotes\Enums\QuoteStatus;
    use Modules\Quotes\Services\QuoteService;

    /** @var \Modules\Quotes\Models\Quote $quote */
    $quote = $this->getRecord();
    $resource = static::getResource();
    $user = auth()->user();
    $client = $quote->prospect;
    $address = $client?->primaryAddress ?? $client?->addresses()->first();
    $phone = $client?->communications->first(fn ($c) => LegacyFormat::enumValue($c->communication_type) === CommunicationType::PHONE->value)?->communication_value;
    $canEmail = $user?->can(Permission::EMAIL_QUOTES->value);
    $hasRecipient = $canEmail && filled(app(QuoteService::class)->resolveEmailDefaults($quote)['recipient']);
    $guestUrl = $quote->url_key ? route('quotes.guest.show', $quote) : null;
@endphp
<x-core::legacy.page>
    <x-core::legacy.form submit="save" id="quote_form">

        <x-core::legacy.headerbar>
            <x-slot:heading>
                {{ trans('ip.quote') }} {{ $quote->quote_number ? '#' . $quote->quote_number : trans('ip.id') . ': ' . $quote->getKey() }}
            </x-slot:heading>

            <x-core::legacy.headerbar-item class="flex items-center gap-[4px]">
                <x-core::legacy.options icon="caret-down" class="btn-group-sm">
                    <x-core::legacy.options-item icon="print" id="btn_generate_pdf" wire:click="mountAction('download_pdf')">
                        {{ trans('ip.download_pdf') }}
                    </x-core::legacy.options-item>
                    @if ($canEmail)
                        @if ($hasRecipient)
                            <x-core::legacy.options-item icon="send" id="btn_send_email" wire:click="mountAction('email_quote')">
                                {{ trans('ip.send_email') }}
                            </x-core::legacy.options-item>
                        @else
                            <x-core::legacy.options-item icon="send" id="btn_send_email" disabled class="cursor-not-allowed opacity-60"
                                                         title="{{ trans('ip.customer_has_no_email') }}">
                                {{ trans('ip.send_email') }}
                            </x-core::legacy.options-item>
                        @endif
                    @endif
                    @if ($quote->quote_status !== QuoteStatus::CONVERTED && $user?->can(Permission::CONVERT_TO_INVOICE_QUOTES->value))
                        <x-core::legacy.options-item icon="refresh" id="btn_quote_to_invoice" data-quote-id="{{ $quote->getKey() }}"
                                                     wire:click="mountAction('convert_to_invoice')">
                            {{ trans('ip.quote_to_invoice') }}
                        </x-core::legacy.options-item>
                    @endif
                    <x-core::legacy.options-item icon="copy" id="btn_copy_quote" data-quote-id="{{ $quote->getKey() }}"
                                                 wire:click="mountAction('copy_quote')">
                        {{ trans('ip.copy_quote') }}
                    </x-core::legacy.options-item>
                    @if ($resource::canDelete($quote) && ! in_array($quote->quote_status, [QuoteStatus::APPROVED, QuoteStatus::REJECTED], true))
                        <x-core::legacy.options-item icon="trash-o" id="btn_delete_quote" wire:click="mountAction('delete')">
                            {{ trans('ip.delete') }}
                        </x-core::legacy.options-item>
                    @endif
                </x-core::legacy.options>

                <x-core::legacy.btn id="btn_save_quote" type="submit" variant="success" size="sm" icon="check" wire:loading.attr="disabled">
                    {{ trans('ip.save') }}
                </x-core::legacy.btn>
            </x-core::legacy.headerbar-item>
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <div class="quote">

                <x-core::legacy.row>
                    <x-core::legacy.col xs="12" sm="6" md="5">
                        <div x-data="{ changeClient: false }">
                            <h3>
                                @if ($client)
                                    <a href="{{ RelationResource::getUrl('view', ['record' => $client]) }}">{{ $client->company_name }}</a>
                                @endif
                                <button type="button" id="quote_change_client" class="small cursor-pointer align-middle text-[#777] hover:text-[#333]"
                                        title="{{ trans('ip.change_client') }}" x-on:click="changeClient = ! changeClient">
                                    <x-core::legacy.icon name="edit" size="w-[16px] h-[16px]" />
                                </button>
                            </h3>
                            <div x-show="changeClient" x-cloak class="mt-[10px]">
                                <x-core::legacy.field name="prospect_id" />
                            </div>
                        </div>
                        <br>
                        <div class="client-address">
                            {{-- v1 clients/partial_client_address.php --}}
                            @if ($address)
                                @if ($address->address_1)<span class="client-address-street-line">{{ trim($address->address_1 . ' ' . $address->number) }}<br></span>@endif
                                @if ($address->address_2)<span class="client-address-street-line">{{ $address->address_2 }}<br></span>@endif
                                <span class="client-adress-town-line">{{ trim(collect([$address->city, $address->state_or_province, $address->postal_code])->filter()->implode(' ')) }}</span>
                                @if ($address->country)<br><span class="client-adress-country-line">{{ $address->country }}</span>@endif
                            @endif
                        </div>
                        @if ($phone || $client?->email)
                            <hr>
                        @endif
                        @if ($phone)
                            <div>{{ trans('ip.phone') }}:&nbsp;{{ $phone }}</div>
                        @endif
                        @if ($client?->email)
                            <div>{{ trans('ip.email') }}:&nbsp;<a href="mailto:{{ $client->email }}">{{ $client->email }}</a></div>
                        @endif
                    </x-core::legacy.col>

                    <x-core::legacy.col xs="12" class="md:hidden"><br></x-core::legacy.col>

                    <x-core::legacy.col xs="12" sm="6" md="7" class="lg:pl-[8.333%]">
                        <div class="details-box rounded-[4px] border border-[#ddd] bg-[#f9f9f9] p-[15px]">
                            <x-core::legacy.row>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field name="quote_number" class="quote-properties" />
                                    <x-core::legacy.field name="quoted_at" class="quote-properties" />
                                    <x-core::legacy.field name="quote_expires_at" class="quote-properties" />
                                    <x-core::legacy.field name="numbering_id" class="quote-properties" />
                                </x-core::legacy.col>
                                <x-core::legacy.col xs="12" md="6">
                                    <x-core::legacy.field name="quote_status" class="quote-properties" />

                                    <x-core::legacy.form-group :label="trans('ip.quote_password')" for="quote_password" class="quote-properties">
                                        <x-core::legacy.input id="quote_password" readonly :value="$quote->quote_password" />
                                    </x-core::legacy.form-group>

                                    @if ($quote->quote_status !== QuoteStatus::DRAFT && $guestUrl)
                                        <x-core::legacy.form-group :label="trans('ip.guest_url')" for="quote-guest-url" class="quote-properties">
                                            <div class="input-group flex" x-data="{ copied: false }">
                                                <x-core::legacy.input id="quote-guest-url" readonly :value="$guestUrl" class="!rounded-r-none" />
                                                <button type="button" class="input-group-addon to-clipboard -ml-px cursor-pointer rounded-r-[4px] border border-[#ccc] bg-[#eee] px-[12px] text-[#555]"
                                                        x-on:click="navigator.clipboard?.writeText(@js($guestUrl)); copied = true; setTimeout(() => copied = false, 1500)">
                                                    <span x-show="! copied"><x-core::legacy.icon name="copy" /></span>
                                                    <span x-show="copied" x-cloak><x-core::legacy.icon name="check" /></span>
                                                </button>
                                            </div>
                                        </x-core::legacy.form-group>
                                    @endif

                                    <x-core::legacy.field name="client_reference" class="quote-properties" />
                                    <x-core::legacy.field name="work_order" class="quote-properties" no-margin />
                                </x-core::legacy.col>
                            </x-core::legacy.row>
                        </div>
                    </x-core::legacy.col>
                </x-core::legacy.row>

            </div>

            @include('quotes::filament.company.resources.quotes.partials.itemlist-table', ['quote' => $quote])

            <hr>

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="6">
                    <x-core::legacy.panel :heading="trans('ip.notes')" no-margin>
                        <x-core::legacy.field name="notes" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
