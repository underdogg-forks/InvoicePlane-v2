<?php

namespace Modules\Clients\Filament\Company\Resources\Contacts\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Clients\Filament\Company\Resources\Contacts\ContactResource;
use Modules\Clients\Services\ContactService;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v2-only resource in the v1 form layout (modelled on the "Personal information" /
 * "Contact information" panels of v1 clients/form), create.
 */
class CreateContact extends CreateRecord
{
    use HasLegacyLayout;

    protected static string $resource = ContactResource::class;

    protected string $view = 'clients::filament.company.resources.contacts.pages.create-contact';

    /**
     * Same service call the former "New contact" modal on the list page made.
     */
    protected function handleRecordCreation(array $data): Model
    {
        return app(ContactService::class)->createContact($data);
    }

    /**
     * v1 forms return to the list after saving.
     */
    protected function getRedirectUrl(): string
    {
        return ContactResource::getUrl('index');
    }
}
