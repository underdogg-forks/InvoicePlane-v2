<?php

namespace Modules\Quotes\Filament\Company\Resources\Quotes\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource;
use Modules\Quotes\Services\QuoteService;

use function request;

/**
 * v1 quotes/modal_create_quote: client, quote date, password and group (plus the fields v2
 * requires up front: number, status). Like v1, creating lands on the quote screen
 * (EditQuote = v1 quotes/view), where the items are added.
 */
class CreateQuote extends CreateRecord
{
    use HasLegacyLayout;

    protected static string $resource = QuoteResource::class;

    protected string $view = 'quotes::filament.company.resources.quotes.pages.create-quote';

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
            $this->form->fill(['prospect_id' => $customerId]);
        }
    }

    protected function handleRecordCreation(array $data): Model
    {
        return app(QuoteService::class)->createQuote($data);
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        $number = $this->record?->quote_number;

        if (filled($number)) {
            return trans('ip.quote_created_with_number', ['number' => $number]);
        }

        return parent::getCreatedNotificationTitle();
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($customerId = request()->integer('customer_id')) {
            $data['prospect_id'] = $customerId;
        }

        return $data;
    }
}
