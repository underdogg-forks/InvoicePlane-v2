{{--
    Port of InvoicePlane v1.7.3 application/modules/clients/views/view.php
    Page class: Modules\Clients\Filament\Company\Resources\Relations\Pages\ViewRelation

    v1 tabs: Details / Quotes / Invoices / Payments. The quote, invoice and payment tabs reuse the
    v1 partial tables of their own modules (as v1 did); resources v1 did not have (expenses, tasks,
    projects) keep their Filament relation managers, each in an extra tab.
--}}
@php
    use Modules\Clients\Filament\Company\Resources\Relations\RelationManagers\ExpensesRelationManager;
    use Modules\Clients\Filament\Company\Resources\Relations\RelationManagers\ProjectsRelationManager;
    use Modules\Clients\Filament\Company\Resources\Relations\RelationManagers\TasksRelationManager;
    use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
    use Modules\Core\Enums\Permission;
    use Modules\Core\Support\LegacyFormat;
    use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;
    use Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource;

    /** @var \Modules\Clients\Models\Relation $client */
    $client = $this->getRecord();
    $user = auth()->user();
    $address = $client->primaryAddress ?? $client->addresses()->first();
    $contact = $client->primaryContact;

    $tabs = [
        'client-details' => trans('ip.details'),
        'client-quotes' => trans('ip.quotes'),
        'client-invoices' => trans('ip.invoices'),
        'client-payments' => trans('ip.payments'),
    ];
    $managerTabs = [
        'client-expenses' => [trans('ip.expenses'), ExpensesRelationManager::class],
        'client-tasks' => [trans('ip.tasks'), TasksRelationManager::class],
        'client-projects' => [trans('ip.projects'), ProjectsRelationManager::class],
    ];
    foreach ($managerTabs as $key => [$label, $manager]) {
        if ($manager::canViewForRecord($client, static::class)) {
            $tabs[$key] = $label;
        } else {
            unset($managerTabs[$key]);
        }
    }
@endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="$client->company_name">
        <x-core::legacy.headerbar-item>
            <x-core::legacy.btn-group class="btn-group-sm">
                @if ($user?->can(Permission::CREATE_QUOTES->value))
                    <x-core::legacy.btn size="sm" icon="file" class="client-create-quote" data-client-id="{{ $client->getKey() }}"
                                        :href="QuoteResource::hasPage('create') ? QuoteResource::getUrl('create', ['customer_id' => $client->getKey()]) : QuoteResource::getUrl('index', ['action' => 'create', 'customer_id' => $client->getKey()])">
                        {{ trans('ip.create_quote') }}
                    </x-core::legacy.btn>
                @endif
                @if ($user?->can(Permission::CREATE_INVOICES->value))
                    <x-core::legacy.btn size="sm" icon="file-text" class="client-create-invoice" data-client-id="{{ $client->getKey() }}"
                                        :href="InvoiceResource::hasPage('create') ? InvoiceResource::getUrl('create', ['customer_id' => $client->getKey()]) : InvoiceResource::getUrl('index', ['action' => 'create', 'customer_id' => $client->getKey()])">
                        {{ trans('ip.create_invoice') }}
                    </x-core::legacy.btn>
                @endif
                @if (RelationResource::canEdit($client))
                    <x-core::legacy.btn size="sm" icon="edit" :href="RelationResource::getUrl('edit', ['record' => $client])">
                        {{ trans('ip.edit') }}
                    </x-core::legacy.btn>
                @endif
                @if (RelationResource::canDelete($client) && ! $client->hasLinkedRecords())
                    <x-core::legacy.btn size="sm" variant="danger" icon="trash-o" wire:click="mountAction('delete')">
                        {{ trans('ip.delete') }}
                    </x-core::legacy.btn>
                @endif
            </x-core::legacy.btn-group>
        </x-core::legacy.headerbar-item>
    </x-core::legacy.headerbar>

    <x-core::legacy.tabs :tabs="$tabs" id="content" class="tabs-below no-padding">

        <x-core::legacy.tab-pane name="client-details" rich>

            <x-core::legacy.alerts />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" sm="6" md="6" lg="8">
                    <h3>{{ $client->company_name }}</h3>
                    <p class="mb-[10px] mt-[10px]">
                        {{-- v1 clients/partial_client_address.php --}}
                        <span class="client-address">
                            @if ($address)
                                @if ($address->address_1)<span class="client-address-street-line">{{ trim($address->address_1 . ' ' . $address->number) }}<br></span>@endif
                                @if ($address->address_2)<span class="client-address-street-line">{{ $address->address_2 }}<br></span>@endif
                                <span class="client-adress-town-line">{{ trim(collect([$address->city, $address->state_or_province, $address->postal_code])->filter()->implode(' ')) }}</span>
                                @if ($address->country)<br><span class="client-adress-country-line">{{ $address->country }}</span>@endif
                            @endif
                        </span>
                    </p>
                </x-core::legacy.col>
                <x-core::legacy.col xs="12" sm="6" md="6" lg="4">
                    <x-core::legacy.table bordered no-margin :responsive="false">
                        <tr>
                            <th>{{ trans('ip.language') }}</th>
                            <td class="td-amount">{{ ucfirst((string) $client->language) }}</td>
                        </tr>
                        <tr>
                            <th>{{ trans('ip.total_billed') }}</th>
                            <td class="td-amount">{{ LegacyFormat::currency(RelationResource::legacyTotalBilled($client), $client->currency_code) }}</td>
                        </tr>
                        <tr>
                            <th>{{ trans('ip.total_paid') }}</th>
                            <th class="td-amount">{{ LegacyFormat::currency(RelationResource::legacyTotalPaid($client), $client->currency_code) }}</th>
                        </tr>
                        <tr>
                            <th>{{ trans('ip.total_balance') }}</th>
                            <td class="td-amount">{{ LegacyFormat::currency(RelationResource::legacyBalance($client), $client->currency_code) }}</td>
                        </tr>
                    </x-core::legacy.table>
                </x-core::legacy.col>
            </x-core::legacy.row>

            <hr>

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" sm="6">
                    <x-core::legacy.panel :heading="trans('ip.contact_information')" flush no-margin>
                        <x-core::legacy.table no-margin :responsive="false">
                            @if ($contact)
                                <tr>
                                    <th>{{ trans('ip.contact') }} ({{ trans('ip.invoicing') }})</th>
                                    <td>{{ $contact->full_name }}</td>
                                </tr>
                            @endif
                            @if ($client->email)
                                <tr>
                                    <th>{{ trans('ip.email') }}</th>
                                    <td><a href="mailto:{{ $client->email }}">{{ $client->email }}</a></td>
                                </tr>
                            @endif
                            @foreach ($client->communications as $communication)
                                <tr>
                                    <th>{{ LegacyFormat::enumLabel($communication->communication_type) ?: ucfirst((string) $communication->getRawOriginal('communication_type')) }}</th>
                                    <td>{{ $communication->communication_value }}</td>
                                </tr>
                            @endforeach
                        </x-core::legacy.table>
                    </x-core::legacy.panel>
                </x-core::legacy.col>

                <x-core::legacy.col xs="12" sm="6">
                    <x-core::legacy.panel :heading="trans('ip.tax_information')" flush no-margin>
                        <x-core::legacy.table no-margin :responsive="false">
                            <tr>
                                <th>{{ trans('ip.company') }}</th>
                                <td>{{ $client->trading_name ?: $client->company_name }}</td>
                            </tr>
                            <tr>
                                <th>{{ trans('ip.relation_number') }}</th>
                                <td>{{ $client->relation_number }}</td>
                            </tr>
                            @if ($client->vat_number)
                                <tr>
                                    <th>{{ trans('ip.vat_id') }}</th>
                                    <td>{{ $client->vat_number }}</td>
                                </tr>
                            @endif
                            @if ($client->coc_number)
                                <tr>
                                    <th>{{ trans('ip.coc_number') }}</th>
                                    <td>{{ $client->coc_number }}</td>
                                </tr>
                            @endif
                            @if ($client->id_number)
                                <tr>
                                    <th>{{ trans('ip.id_number') }}</th>
                                    <td>{{ $client->id_number }}</td>
                                </tr>
                            @endif
                        </x-core::legacy.table>
                    </x-core::legacy.panel>
                </x-core::legacy.col>
            </x-core::legacy.row>

            <hr>

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="6">
                    <x-core::legacy.panel :heading="trans('ip.notes')" no-margin>
                        <div id="notes_list">
                            @include('clients::filament.company.resources.relations.partials.notes', ['clientNotes' => $client->notes()->latest('noted_at')->get()])
                        </div>
                        @if ($this->canManageNotes())
                            <div @class(['input-group flex', 'has-error' => $errors->has('clientNote')])>
                                <x-core::legacy.input as="textarea" id="client_note" rows="2" wire:model="clientNote"
                                                      class="!resize-none !rounded-r-none"></x-core::legacy.input>
                                <x-core::legacy.btn id="save_client_note" class="input-group-addon !rounded-l-none -ml-px"
                                                    wire:click="saveClientNote">
                                    {{ trans('ip.add_note') }}
                                </x-core::legacy.btn>
                            </div>
                            @error('clientNote')
                                <span class="help-block mt-[5px] block text-[12px] text-[#a94442]">{{ $message }}</span>
                            @enderror
                        @endif
                    </x-core::legacy.panel>
                </x-core::legacy.col>
            </x-core::legacy.row>
        </x-core::legacy.tab-pane>

        <x-core::legacy.tab-pane name="client-quotes" class="table-content">
            @includeIf('quotes::filament.company.resources.quotes.partials.quote-table', [
                'records' => $client->quotes()->latest('quoted_at')->limit(50)->get(), 'embedded' => true,
            ])
        </x-core::legacy.tab-pane>

        <x-core::legacy.tab-pane name="client-invoices" class="table-content">
            @includeIf('invoices::filament.company.resources.invoices.partials.invoice-table', [
                'records' => $client->invoices()->latest('invoiced_at')->limit(50)->get(), 'embedded' => true,
            ])
        </x-core::legacy.tab-pane>

        <x-core::legacy.tab-pane name="client-payments" class="table-content">
            @includeIf('payments::filament.company.resources.payments.partials.payments-table', [
                'records' => $client->payments()->latest('paid_at')->limit(50)->get(), 'embedded' => true,
            ])
        </x-core::legacy.tab-pane>

        @foreach ($managerTabs as $key => [$label, $manager])
            <x-core::legacy.tab-pane :name="$key" class="table-content">
                @livewire($manager, ['ownerRecord' => $client, 'pageClass' => static::class], key($key))
            </x-core::legacy.tab-pane>
        @endforeach

    </x-core::legacy.tabs>
</x-core::legacy.page>
