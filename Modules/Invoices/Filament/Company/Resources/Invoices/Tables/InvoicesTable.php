<?php

namespace Modules\Invoices\Filament\Company\Resources\Invoices\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;
use Modules\Core\Enums\NumberingType;
use Modules\Core\Enums\Permission;
use Modules\Core\Models\Numbering;
use Modules\Core\Support\DateHelpers;
use Modules\Invoices\Enums\InvoiceStatus;
use Modules\Invoices\Filament\Company\Actions\CopyInvoiceAction;
use Modules\Invoices\Filament\Company\Actions\EmailInvoiceAction;
use Modules\Invoices\Filament\Company\Actions\EnterPaymentAction;
use Modules\Invoices\Filament\Company\Actions\SendReminderAction;
use Modules\Invoices\Models\Invoice;
use Modules\Invoices\Services\InvoiceService;

class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            // The v1 invoice table (partials/invoice-table.blade.php) shows the client and the balance.
            ->modifyQueryUsing(fn (Builder $query) => $query->with('customer')->withSum('payments', 'payment_amount'))
            ->columns([
                TextColumn::make('invoice_status')
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        $status = $state instanceof InvoiceStatus ? $state : InvoiceStatus::tryFrom($state);

                        return $status?->label();
                    })
                    ->color(function ($state) {
                        $status = $state instanceof InvoiceStatus ? $state : InvoiceStatus::tryFrom($state);

                        return $status?->color() ?? 'secondary';
                    })
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('invoice_number')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('customer.company_name')->limit(10)
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('invoiced_at')
                    ->date()
                    ->since()
                    ->searchable()
                    ->sortable()
                    ->hiddenFrom('sm'),
                TextColumn::make('invoice_due_at')
                    ->label(trans('ip.invoice_due_at'))
                    ->color(fn ($state, $record) => $record?->due_intensity ?? 'secondary')
                    ->formatStateUsing(function ($state) {
                        if ( ! $state) {
                            return '-';
                        }
                        $days = now()->diffInDays($state, false);
                        if ($days < 0) {
                            return DateHelpers::formatSince($state, 3600);
                        }

                        return DateHelpers::formatDate($state);
                    })
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('invoice_total')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('numbering_id')
                    ->label(trans('ip.numbering'))
                    ->options(fn (): array => Numbering::query()
                        ->where('type', NumberingType::INVOICE->value)
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->toArray()),
            ])
            ->recordActions([
                ActionGroup::make([
                    // v1 "Edit" is a link to the invoice page (EditInvoice) — rendered by the legacy table partial.
                    CopyInvoiceAction::make('copy')
                        ->visible(fn () => auth()->user()?->can(Permission::DUPLICATE_INVOICES->value)),
                    EnterPaymentAction::make(),
                    Action::make('download pdf')
                        ->visible(fn () => auth()->user()?->can(Permission::DOWNLOAD_INVOICES->value))
                        ->label(trans('ip.download_pdf'))
                        ->icon('heroicon-o-printer')
                        ->action(fn (Invoice $record) => app(InvoiceService::class)->generatePdf($record)),
                    EmailInvoiceAction::make()
                        ->visible(fn () => auth()->user()?->can(Permission::EMAIL_INVOICES->value))
                        ->disabled(fn (Invoice $record): bool => blank(app(InvoiceService::class)->resolveEmailDefaults($record)['recipient']))
                        ->tooltip(fn (Invoice $record): ?string => blank(app(InvoiceService::class)->resolveEmailDefaults($record)['recipient'])
                            ? trans('ip.customer_has_no_email')
                            : null),
                    SendReminderAction::make()
                        ->visible(fn (Invoice $record): bool => auth()->user()?->can(Permission::EMAIL_INVOICES->value)
                            && SendReminderAction::isOverdue($record)),
                    DeleteAction::make('delete')
                        ->modalHeading(trans('ip.delete_invoice'))
                        ->modalDescription(trans('ip.delete_invoice_warning'))
                        ->modalSubmitActionLabel(trans('ip.confirm_deletion'))
                        ->visible(fn (Invoice $record) => auth()->user()?->can(Permission::DELETE_INVOICES->value)
                            && $record->invoice_status !== InvoiceStatus::PAID)
                        ->action(function (Invoice $record, array $data) {
                            try {
                                app(InvoiceService::class)->deleteInvoice($record);
                            } catch (InvalidArgumentException $e) {
                                \Filament\Notifications\Notification::make()
                                    ->title($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()?->can(Permission::DELETE_INVOICES->value)),
                ]),
            ])
            ->defaultSort('invoice_due_at', 'desc');
    }
}
