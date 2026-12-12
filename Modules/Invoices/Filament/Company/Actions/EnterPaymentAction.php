<?php

namespace Modules\Invoices\Filament\Company\Actions;

use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Modules\Core\Enums\Permission;
use Modules\Invoices\Enums\InvoiceStatus;
use Modules\Invoices\Models\Invoice;
use Modules\Payments\Enums\PaymentMethod;
use Modules\Payments\Services\PaymentService;

/**
 * v1 "Enter Payment" (payments/modal_add_payment, opened from the invoice table and the invoice
 * page): Invoice, Amount, Payment Date, Payment Method.
 *
 * Shared by the invoice table row action and the invoice page's Options dropdown.
 */
class EnterPaymentAction
{
    /**
     * Invoices a payment can be entered for (v1: any invoice with an open balance).
     */
    public static function isPayable(Invoice $record): bool
    {
        return in_array($record->invoice_status, [
            InvoiceStatus::SENT,
            InvoiceStatus::VIEWED,
            InvoiceStatus::PARTIALLY_PAID,
            InvoiceStatus::OVERDUE,
        ], true);
    }

    public static function make(): Action
    {
        return Action::make('enter_payment')
            ->label(trans('ip.enter_payment'))
            ->icon('heroicon-o-banknotes')
            ->visible(fn (Invoice $record) => auth()->user()?->can(Permission::CREATE_PAYMENTS->value)
                && static::isPayable($record))
            ->schema([
                Placeholder::make('invoice')
                    ->label(trans('ip.invoice'))
                    ->content(fn (Invoice $record) => mb_trim(
                        ($record->invoice_number ?? '#' . $record->id)
                        . ' – ' . ($record->customer?->company_name ?? '')
                    )),
                TextInput::make('payment_amount')
                    ->label(trans('ip.payment_amount'))
                    ->numeric()
                    ->minValue(0.01)
                    ->required(),
                DatePicker::make('paid_at')
                    ->label(trans('ip.paid_at'))
                    ->required(),
                Select::make('payment_method')
                    ->label(trans('ip.payment_method'))
                    ->options(
                        collect(PaymentMethod::cases())
                            ->mapWithKeys(fn (PaymentMethod $method) => [
                                $method->value => $method->label(),
                            ])
                            ->toArray()
                    )
                    ->native(false)
                    ->required(),
            ])
            ->fillForm(fn (Invoice $record) => [
                'payment_amount' => app(PaymentService::class)->amountOwed($record),
                'paid_at'        => now()->toDateString(),
            ])
            ->action(function (Invoice $record, array $data): void {
                app(PaymentService::class)->enterInvoicePayment($record, $data);

                Notification::make()
                    ->title(trans('ip.payment_recorded'))
                    ->success()
                    ->send();
            });
    }
}
