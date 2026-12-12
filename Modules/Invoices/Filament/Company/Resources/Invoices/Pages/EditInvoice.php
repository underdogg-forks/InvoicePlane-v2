<?php

namespace Modules\Invoices\Filament\Company\Resources\Invoices\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Modules\Core\Enums\Permission;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Invoices\Enums\InvoiceStatus;
use Modules\Invoices\Filament\Company\Actions\CopyInvoiceAction;
use Modules\Invoices\Filament\Company\Actions\CreateCreditInvoiceAction;
use Modules\Invoices\Filament\Company\Actions\CreateRecurringAction;
use Modules\Invoices\Filament\Company\Actions\EmailInvoiceAction;
use Modules\Invoices\Filament\Company\Actions\EnterPaymentAction;
use Modules\Invoices\Filament\Company\Actions\SendReminderAction;
use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;
use Modules\Invoices\Services\InvoiceService;
use Modules\Products\Models\Product;

/**
 * v1 invoices/view: the invoice screen — headerbar with the Options dropdown and Save, client
 * block + details box, the item table with its totals, terms / notes / attachments.
 */
class EditInvoice extends EditRecord
{
    use HasLegacyLayout;

    protected static string $resource = InvoiceResource::class;

    protected string $view = 'invoices::filament.company.resources.invoices.pages.edit-invoice';

    public function save(bool $shouldRedirect = true, bool $shouldSendSavedNotification = true): void
    {
        $this->authorizeAccess();

        $this->callHook('beforeValidate');
        $data = $this->form->getState();
        $this->callHook('afterValidate');

        $data = $this->mutateFormDataBeforeSave($data);
        $this->callHook('beforeSave');

        $this->record = $this->handleRecordUpdate($this->getRecord(), $data);

        $this->callHook('afterSave');

        if ($shouldSendSavedNotification) {
            $this->getSavedNotification()?->send();
        }

        if ($shouldRedirect) {
            $this->redirect($this->getRedirectUrl());
        }
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(InvoiceService::class)->updateInvoice($record, $data);
    }

    /**
     * The actions behind the v1 invoice headerbar "Options" dropdown (and the item table's
     * "Add product" button). They are mounted from the legacy Blade view (`mountAction('name')`);
     * the modals are v1's modal_*.php views rebuilt as Filament action schemas.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')
                ->label(trans('ip.preview'))
                ->icon(Heroicon::OutlinedEye)
                ->modalHeading(fn () => trans('ip.invoice') . ' ' . ($this->getRecord()->invoice_number ?? trans('ip.draft')))
                ->modalContent(fn () => new HtmlString(
                    app(InvoiceService::class)->renderHtml($this->getRecord())
                ))
                ->modalSubmitAction(false)
                ->modalCancelActionLabel(trans('ip.close'))
                ->slideOver()
                ->modalWidth('3xl'),

            // v1 modal_create_credit.php
            CreateCreditInvoiceAction::make()
                ->visible(fn () => in_array($this->getRecord()->invoice_status, [
                    InvoiceStatus::SENT,
                    InvoiceStatus::PAID,
                    InvoiceStatus::PARTIALLY_PAID,
                ])),

            // v1 "Enter Payment" (payments modal)
            EnterPaymentAction::make(),

            Action::make('download_pdf')
                ->label(trans('ip.download_pdf'))
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->action(fn () => app(InvoiceService::class)->generatePdf($this->getRecord())),

            // v1 mailer/invoice.php
            EmailInvoiceAction::make()
                ->visible(fn () => auth()->user()?->can(Permission::EMAIL_INVOICES->value)),

            SendReminderAction::make()
                ->visible(fn () => auth()->user()?->can(Permission::EMAIL_INVOICES->value)
                    && SendReminderAction::isOverdue($this->getRecord())),

            // v1 modal_create_recurring.php
            CreateRecurringAction::make(),

            // v1 modal_copy_invoice.php
            CopyInvoiceAction::make('copy_invoice', redirectToCopy: true),

            // v1 ".btn_add_product" (products/modal_product_lookups): adds one item row per chosen product.
            Action::make('add_product')
                ->label(trans('ip.add_product'))
                ->icon(Heroicon::OutlinedCircleStack)
                ->modalHeading(trans('ip.add_product'))
                ->modalSubmitActionLabel(trans('ip.submit'))
                ->modalCancelActionLabel(trans('ip.cancel'))
                ->schema([
                    Select::make('product_ids')
                        ->label(trans('ip.products'))
                        ->options(fn (): array => Product::query()->orderBy('product_name')->pluck('product_name', 'id')->all())
                        ->multiple()
                        ->searchable()
                        ->preload()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->addProductRows($data['product_ids'] ?? []);
                }),

            // v1 modal_delete_invoice.php
            DeleteAction::make()
                ->modalHeading(trans('ip.delete_invoice'))
                ->modalDescription(trans('ip.delete_invoice_warning'))
                ->modalSubmitActionLabel(trans('ip.confirm_deletion'))
                ->hidden(fn () => $this->getRecord()->invoice_status === InvoiceStatus::PAID
                    || $this->getRecord()->is_read_only),
        ];
    }

    /**
     * Appends one row per product to the items repeater state, prefilled from the product
     * (name, description, price, tax rate, unit) — what v1's product lookup modal did.
     *
     * @param array<int|string> $productIds
     */
    protected function addProductRows(array $productIds): void
    {
        $items = $this->data['invoiceItems'] ?? [];

        foreach (Product::query()->whereKey($productIds)->orderBy('product_name')->get() as $product) {
            $items[(string) Str::uuid()] = [
                'product_id'      => $product->getKey(),
                'item_name'       => $product->product_name,
                'description'     => $product->description,
                'quantity'        => 1,
                'price'           => (float) $product->price,
                'discount'        => 0,
                'tax_rate_id'     => $product->tax_rate_id,
                'product_unit_id' => $product->unit_id,
                'subtotal'        => number_format((float) $product->price, 2, '.', ''),
            ];
        }

        $this->data['invoiceItems']          = $items;
        $this->data['invoice_item_subtotal'] = number_format(
            collect($items)->sum(fn (array $item) => (float) ($item['subtotal'] ?? 0)),
            2,
            '.',
            '',
        );
    }
}
