<?php

namespace Modules\Clients\Filament\Company\Resources\Contacts\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Clients\Filament\Company\Resources\Contacts\ContactResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v2-only resource (v1 kept contact data inside the client form) in the v1 index
 * layout, modelled on v1 clients/index + clients/partial_client_table.
 */
class ListContacts extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = ContactResource::class;

    protected string $view = 'clients::filament.company.resources.contacts.pages.list-contacts';

    /**
     * The v1 headerbar links straight to the create page; no modal create action.
     *
     * @return array<\Filament\Actions\Action>
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
