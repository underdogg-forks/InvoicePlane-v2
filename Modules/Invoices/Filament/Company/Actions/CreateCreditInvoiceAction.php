<?php

namespace Modules\Invoices\Filament\Company\Actions;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use InvalidArgumentException;
use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;
use Modules\Invoices\Models\Invoice;
use Modules\Invoices\Services\InvoiceService;

/**
 * v1 invoices/modal_create_credit.php: Invoice Password, the credit invoice details
 * (client, credit invoice date, invoice group), the red warning, Confirm / Cancel.
 *
 * Runs InvoiceService::createCreditNote() and lands on the new credit invoice, like v1.
 */
class CreateCreditInvoiceAction
{
    public static function make(): Action
    {
        return Action::make('create_credit_note')
            ->label(trans('ip.create_credit_invoice'))
            ->icon(Heroicon::OutlinedDocumentMinus)
            ->modalHeading(trans('ip.create_credit_invoice'))
            ->modalSubmitActionLabel(trans('ip.confirm'))
            ->modalCancelActionLabel(trans('ip.cancel'))
            ->schema([
                TextInput::make('invoice_password')
                    ->label(trans('ip.invoice_password'))
                    ->maxLength(255)
                    ->autocomplete(false),
            ])
            ->modalContentFooter(fn (Invoice $record) => view(
                'invoices::filament.company.resources.invoices.partials.modal-create-credit',
                ['invoice' => $record],
            ))
            ->action(function (Invoice $record, array $data, $livewire): void {
                try {
                    $creditNote = app(InvoiceService::class)->createCreditNote($record);
                } catch (InvalidArgumentException $e) {
                    Notification::make()
                        ->title($e->getMessage())
                        ->danger()
                        ->send();

                    return;
                }

                if (filled($data['invoice_password'] ?? null)) {
                    $creditNote->update(['invoice_password' => $data['invoice_password']]);
                }

                Notification::make()
                    ->title(trans('ip.credit_note_created'))
                    ->success()
                    ->send();

                $livewire->redirect(InvoiceResource::getUrl('edit', ['record' => $creditNote]));
            });
    }
}
