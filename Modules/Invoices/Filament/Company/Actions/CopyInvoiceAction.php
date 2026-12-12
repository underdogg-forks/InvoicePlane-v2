<?php

namespace Modules\Invoices\Filament\Company\Actions;

use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Modules\Clients\Models\Relation;
use Modules\Core\Enums\NumberingType;
use Modules\Core\Models\Numbering;
use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;
use Modules\Invoices\Models\Invoice;
use Modules\Invoices\Services\InvoiceCopyService;

/**
 * v1 invoices/modal_copy_invoice.php: Client, Invoice Date, Invoice Password, Invoice Group — Submit / Cancel.
 *
 * The copy itself is InvoiceCopyService::copy() (new draft, no number, no payments); the
 * modal's values are then applied to that draft, exactly like v1 let the user pick them
 * for the copy. Left untouched, the defaults give the plain service result.
 */
class CopyInvoiceAction
{
    /**
     * @param string $name             action name ("copy" in the invoice table, "copy_invoice" on the invoice page)
     * @param bool   $redirectToCopy   v1 lands on the new invoice after copying from the invoice page
     */
    public static function make(string $name = 'copy_invoice', bool $redirectToCopy = false): Action
    {
        return Action::make($name)
            ->label(trans('ip.copy_invoice'))
            ->icon(Heroicon::OutlinedDocumentDuplicate)
            ->modalHeading(trans('ip.copy_invoice'))
            ->modalSubmitActionLabel(trans('ip.submit'))
            ->modalCancelActionLabel(trans('ip.cancel'))
            ->schema([
                Select::make('customer_id')
                    ->label(trans('ip.client'))
                    ->options(fn (): array => Relation::query()->orderBy('company_name')->pluck('company_name', 'id')->all())
                    ->searchable()
                    ->required(),
                DatePicker::make('invoiced_at')
                    ->label(trans('ip.invoice_date'))
                    ->required(),
                TextInput::make('invoice_password')
                    ->label(trans('ip.invoice_password'))
                    ->maxLength(255)
                    ->autocomplete(false),
                Select::make('numbering_id')
                    ->label(trans('ip.invoice_group'))
                    ->options(fn (): array => Numbering::query()
                        ->where('type', NumberingType::INVOICE->value)
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all()),
            ])
            ->fillForm(fn (Invoice $record): array => [
                'customer_id'  => $record->customer_id,
                'invoiced_at'  => now()->toDateString(),
                'numbering_id' => $record->numbering_id,
            ])
            ->action(function (Invoice $record, array $data, $livewire) use ($redirectToCopy): void {
                $copy = app(InvoiceCopyService::class)->copy($record);

                $invoicedAt = Carbon::parse($data['invoiced_at'] ?? now());

                $copy->update([
                    'customer_id'      => $data['customer_id'] ?? $copy->customer_id,
                    'numbering_id'     => $data['numbering_id'] ?? $copy->numbering_id,
                    'invoice_password' => filled($data['invoice_password'] ?? null) ? $data['invoice_password'] : $copy->invoice_password,
                    'invoiced_at'      => $invoicedAt,
                    'invoice_due_at'   => $invoicedAt->copy()->addDays(30),
                ]);

                Notification::make()
                    ->title(trans('ip.invoice_copied'))
                    ->success()
                    ->send();

                if ($redirectToCopy) {
                    $livewire->redirect(InvoiceResource::getUrl('edit', ['record' => $copy]));
                }
            });
    }
}
