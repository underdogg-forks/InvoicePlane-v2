<?php

namespace Modules\Invoices\Filament\Company\Resources\Invoices\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;
use Modules\Invoices\Services\InvoiceService;

use function request;

/**
 * v1 invoices/modal_create_invoice: v1 created the invoice from a small modal (client, date,
 * password, invoice group) and then landed on the invoice screen to add the items. This page
 * shows those fields first, followed by the other fields v2 requires on creation, and
 * redirects to the invoice screen (EditInvoice) afterwards.
 */
class CreateInvoice extends CreateRecord
{
    use HasLegacyLayout;

    protected static string $resource = InvoiceResource::class;

    protected string $view = 'invoices::filament.company.resources.invoices.pages.create-invoice';

    public function create(bool $another = false): void
    {
        $this->authorizeAccess();

        $this->callHook('beforeValidate');
        $data = $this->form->getState();

        $this->callHook('afterValidate');

        $data = $this->mutateFormDataBeforeCreate($data);
        $this->callHook('beforeCreate');

        $this->record = $this->handleRecordCreation($data);

        $this->callHook('afterCreate');
        $this->rememberData();

        $this->getCreatedNotification()?->send();

        if ($another) {
            $this->form->model($this->getRecord()::class);
            $this->record = null;
            $this->fillForm();

            return;
        }

        $this->redirect($this->getRedirectUrl());
    }

    public function mount(): void
    {
        parent::mount();

        if ($customerId = request()->integer('customer_id')) {
            $this->form->fill(['customer_id' => $customerId]);
        }
    }

    protected function handleRecordCreation(array $data): Model
    {
        return app(InvoiceService::class)->createInvoice($data);
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        $number = $this->record?->invoice_number;

        if (filled($number)) {
            return trans('ip.invoice_created_with_number', ['number' => $number]);
        }

        return parent::getCreatedNotificationTitle();
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($customerId = request()->integer('customer_id')) {
            $data['customer_id'] = $customerId;
        }

        return $data;
    }
}
