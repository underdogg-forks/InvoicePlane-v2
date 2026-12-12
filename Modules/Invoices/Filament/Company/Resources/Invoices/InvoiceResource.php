<?php

namespace Modules\Invoices\Filament\Company\Resources\Invoices;

use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Enums\Permission;
use Modules\Core\Filament\Company\Resources\BaseResource;
use Modules\Invoices\Enums\InvoiceStatus;
use Modules\Invoices\Filament\Company\Resources\Invoices\Pages\CreateInvoice;
use Modules\Invoices\Filament\Company\Resources\Invoices\Pages\EditInvoice;
use Modules\Invoices\Filament\Company\Resources\Invoices\Pages\ListInvoices;
use Modules\Invoices\Filament\Company\Resources\Invoices\Schemas\InvoiceForm;
use Modules\Invoices\Filament\Company\Resources\Invoices\Tables\InvoicesTable;
use Modules\Invoices\Models\Invoice;

class InvoiceResource extends BaseResource
{
    protected static ?string $model = Invoice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?int $navigationSort = 10;

    protected static bool $shouldRegisterNavigation = true;

    protected static bool $isScopedToTenant = true;

    public static function getModelLabel(): string
    {
        return trans('ip.invoices');
    }

    public static function getPluralModelLabel(): string
    {
        return trans('ip.invoices');
    }

    public static function getNavigationLabel(): string
    {
        return trans('ip.invoices');
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getEloquentQuery()->count();
    }

    public static function form(Schema $schema): Schema
    {
        return InvoiceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InvoicesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListInvoices::route('/'),
            'create' => CreateInvoice::route('/create'),
            'edit'   => EditInvoice::route('/{record}/edit'),
        ];
    }

    /**
     * v1 "invoice_paid": the sum of the payments entered for the invoice.
     * Uses the `payments_sum_payment_amount` aggregate when the query loaded it (invoice list).
     */
    public static function legacyPaid(Invoice $invoice): float
    {
        if (array_key_exists('payments_sum_payment_amount', $invoice->getAttributes())) {
            return (float) $invoice->getAttribute('payments_sum_payment_amount');
        }

        return (float) $invoice->payments()->sum('payment_amount');
    }

    /**
     * v1 "invoice_balance": invoice total minus what was paid.
     */
    public static function legacyBalance(Invoice $invoice): float
    {
        return round((float) $invoice->invoice_total - static::legacyPaid($invoice), 2);
    }

    /**
     * v1 "is_overdue": an open invoice whose due date has passed.
     */
    public static function legacyIsOverdue(Invoice $invoice): bool
    {
        return $invoice->invoice_status === InvoiceStatus::OVERDUE
            || (in_array($invoice->invoice_status, [InvoiceStatus::SENT, InvoiceStatus::VIEWED, InvoiceStatus::PARTIALLY_PAID], true)
                && $invoice->invoice_due_at !== null
                && $invoice->invoice_due_at->isPast()
                && ! $invoice->invoice_due_at->isToday());
    }

    /**
     * v1 status label CSS class (".label.draft", ".label.sent", …) for an invoice status.
     */
    public static function legacyStatusClass(?InvoiceStatus $status): string
    {
        return match ($status) {
            InvoiceStatus::DRAFT          => 'draft',
            InvoiceStatus::SENT           => 'sent',
            InvoiceStatus::VIEWED         => 'viewed',
            InvoiceStatus::PARTIALLY_PAID => 'viewed',
            InvoiceStatus::PAID           => 'paid',
            InvoiceStatus::OVERDUE        => 'overdue',
            default                       => 'default',
        };
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can(Permission::VIEW_INVOICES->value) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can(Permission::CREATE_INVOICES->value) ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can(Permission::EDIT_INVOICES->value) ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can(Permission::DELETE_INVOICES->value) ?? false;
    }
}
