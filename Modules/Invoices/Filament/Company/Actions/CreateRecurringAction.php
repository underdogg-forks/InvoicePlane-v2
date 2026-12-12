<?php

namespace Modules\Invoices\Filament\Company\Actions;

use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Modules\Invoices\Enums\RecurringFrequency;
use Modules\Invoices\Models\Invoice;
use Modules\Invoices\Services\RecurringInvoiceService;

/**
 * v1 invoices/modal_create_recurring.php: Every, Start Date, End Date (optional) — Submit / Cancel.
 *
 * Creates the recurrence for the invoice through RecurringInvoiceService::createRecurringInvoice().
 */
class CreateRecurringAction
{
    public static function make(): Action
    {
        return Action::make('create_recurring')
            ->label(trans('ip.create_recurring'))
            ->icon(Heroicon::OutlinedArrowPath)
            ->modalHeading(trans('ip.create_recurring'))
            ->modalSubmitActionLabel(trans('ip.submit'))
            ->modalCancelActionLabel(trans('ip.cancel'))
            ->schema([
                Select::make('frequency')
                    ->label(trans('ip.every'))
                    ->options(RecurringFrequency::class)
                    ->required(),
                DatePicker::make('start_at')
                    ->label(trans('ip.start_date'))
                    ->required(),
                DatePicker::make('end_at')
                    ->label(trans('ip.end_date') . ' (' . trans('ip.optional') . ')')
                    ->afterOrEqual('start_at'),
            ])
            ->fillForm(fn (): array => [
                'frequency' => RecurringFrequency::MONTHLY->value,
                'start_at'  => now()->toDateString(),
            ])
            ->action(function (Invoice $record, array $data): void {
                app(RecurringInvoiceService::class)->createRecurringInvoice([
                    'invoice_id'   => $record->getKey(),
                    'numbering_id' => $record->numbering_id,
                    'frequency'    => $data['frequency'],
                    'start_at'     => $data['start_at'],
                    'end_at'       => $data['end_at'] ?? null,
                ]);

                Notification::make()
                    ->title(trans('ip.recurring_invoice_created'))
                    ->success()
                    ->send();
            });
    }
}
