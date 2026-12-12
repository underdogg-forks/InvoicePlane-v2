<?php

namespace Modules\Quotes\Filament\Company\Resources\Quotes\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Modules\Clients\Models\Relation;
use Modules\Core\Enums\NumberingType;
use Modules\Core\Enums\Permission;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Core\Models\Numbering;
use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;
use Modules\Products\Models\Product;
use Modules\Quotes\Enums\QuoteStatus;
use Modules\Quotes\Filament\Company\Actions\EmailQuoteAction;
use Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource;
use Modules\Quotes\Models\Quote;
use Modules\Quotes\Services\QuoteService;

/**
 * v1 quotes/view: the quote screen (client block, quote details box, item table, totals,
 * notes) with the "Options" dropdown and Save in the headerbar.
 */
class EditQuote extends EditRecord
{
    use HasLegacyLayout;

    protected static string $resource = QuoteResource::class;

    protected string $view = 'quotes::filament.company.resources.quotes.pages.edit-quote';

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
        return app(QuoteService::class)->updateQuote($record, $data);
    }

    /**
     * The v1 quotes/view "Options" dropdown, in v1's order: download PDF, send email,
     * quote to invoice, copy quote, delete — plus the v1 "Add product" lookup of the item
     * table. They are mounted from the legacy headerbar (mountAction) and keep Filament's
     * own modals; the modal texts follow v1's modal_*.php views.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_pdf')
                ->label(trans('ip.download_pdf'))
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->action(fn () => app(QuoteService::class)->generatePdf($this->getRecord())),

            EmailQuoteAction::make()
                ->visible(fn () => auth()->user()?->can(Permission::EMAIL_QUOTES->value))
                ->disabled(function (): bool {
                    return blank(app(QuoteService::class)->resolveEmailDefaults($this->getRecord())['recipient']);
                })
                ->tooltip(function (): ?string {
                    return blank(app(QuoteService::class)->resolveEmailDefaults($this->getRecord())['recipient'])
                        ? trans('ip.customer_has_no_email')
                        : null;
                }),

            // v1 modal_quote_to_invoice.php. v1 asked for an invoice date, password and group;
            // QuoteService::convertQuoteToInvoice() takes none of them (it creates an unnumbered
            // draft dated today), so the modal is a plain v1-titled confirmation.
            Action::make('convert_to_invoice')
                ->label(trans('ip.quote_to_invoice'))
                ->icon(Heroicon::OutlinedDocumentPlus)
                ->visible(fn () => $this->getRecord()->quote_status !== QuoteStatus::CONVERTED
                    && auth()->user()?->can(Permission::CONVERT_TO_INVOICE_QUOTES->value))
                ->requiresConfirmation()
                ->modalHeading(trans('ip.quote_to_invoice'))
                ->modalSubmitActionLabel(trans('ip.submit'))
                ->action(function (): void {
                    try {
                        $invoice = app(QuoteService::class)->convertQuoteToInvoice($this->getRecord());
                    } catch (InvalidArgumentException $e) {
                        Notification::make()->title($e->getMessage())->danger()->send();

                        return;
                    }

                    Notification::make()
                        ->title(trans('ip.quote_converted_to_invoice'))
                        ->success()
                        ->send();

                    // v1 landed on the new invoice.
                    $this->redirect(
                        InvoiceResource::hasPage('edit')
                            ? InvoiceResource::getUrl('edit', ['record' => $invoice])
                            : InvoiceResource::getUrl('index')
                    );
                }),

            // v1 modal_copy_quote.php: client, quote date, invoice group.
            Action::make('copy_quote')
                ->label(trans('ip.copy_quote'))
                ->icon(Heroicon::OutlinedDocumentDuplicate)
                ->modalHeading(trans('ip.copy_quote'))
                ->modalSubmitActionLabel(trans('ip.submit'))
                ->schema(fn (): array => [
                    Select::make('prospect_id')
                        ->label(trans('ip.client'))
                        ->options(fn (): array => Relation::query()->orderBy('company_name')->pluck('company_name', 'id')->all())
                        ->default($this->getRecord()->prospect_id)
                        ->searchable()
                        ->required(),
                    DatePicker::make('quoted_at')
                        ->label(trans('ip.quote_date'))
                        ->default(now()->toDateString())
                        ->native(false)
                        ->required(),
                    Select::make('numbering_id')
                        ->label(trans('ip.invoice_group'))
                        ->options(fn (): array => Numbering::query()
                            ->where('type', NumberingType::QUOTE->value)
                            ->pluck('name', 'id')
                            ->all())
                        ->default($this->getRecord()->numbering_id),
                ])
                ->action(function (array $data): void {
                    $copy = app(QuoteService::class)->duplicateQuote($this->getRecord());

                    // duplicateQuote() copies client/date/group from the source; apply the
                    // values chosen in the v1 copy modal on top of the fresh draft.
                    $copy->update([
                        'prospect_id'  => $data['prospect_id'] ?? $copy->prospect_id,
                        'quoted_at'    => $data['quoted_at'] ?? $copy->quoted_at,
                        'numbering_id' => $data['numbering_id'] ?? $copy->numbering_id,
                    ]);

                    $this->redirect(QuoteResource::getUrl('edit', ['record' => $copy]));
                }),

            // v1 modal_delete_quote.php.
            DeleteAction::make()
                ->modalHeading(trans('ip.delete_quote'))
                ->modalDescription(trans('ip.delete_quote_warning'))
                ->modalSubmitActionLabel(trans('ip.confirm_deletion'))
                ->using(fn (Quote $record): bool => (bool) app(QuoteService::class)->deleteQuote($record))
                ->hidden(fn () => in_array($this->getRecord()->quote_status, [
                    QuoteStatus::APPROVED,
                    QuoteStatus::REJECTED,
                ])),

            // v1 "Add product" (products/modal_product_lookups): pick products, each becomes
            // a new row of the item table (saved with the quote, like any added row).
            Action::make('add_product')
                ->label(trans('ip.add_product'))
                ->icon(Heroicon::OutlinedCircleStack)
                ->modalHeading(trans('ip.add_product'))
                ->modalSubmitActionLabel(trans('ip.submit'))
                ->schema([
                    Select::make('product_ids')
                        ->label(trans('ip.products'))
                        ->options(fn (): array => Product::query()->orderBy('product_name')->pluck('product_name', 'id')->all())
                        ->multiple()
                        ->searchable()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $items = $this->data['quoteItems'] ?? [];

                    foreach (Product::query()->whereKey($data['product_ids'])->get() as $product) {
                        $price = (float) $product->price;

                        $items[(string) Str::uuid()] = [
                            'product_id' => $product->getKey(),
                            'quantity'   => 1,
                            'price'      => $price,
                            'discount'   => 0,
                            'subtotal'   => number_format($price, 2, '.', ''),
                        ];
                    }

                    $this->data['quoteItems'] = $items;
                }),
        ];
    }
}
