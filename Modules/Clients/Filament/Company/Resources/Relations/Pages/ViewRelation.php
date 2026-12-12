<?php

namespace Modules\Clients\Filament\Company\Resources\Relations\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Str;
use Modules\Clients\Exceptions\RelationHasLinkedRecordsException;
use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
use Modules\Clients\Services\RelationService;
use Modules\Core\Enums\UserRole;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;
use Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource;

/**
 * v1 clients/view: headerbar actions + Details / Quotes / Invoices / Payments tabs.
 */
class ViewRelation extends ViewRecord
{
    use HasLegacyLayout;

    /** v1 "#client_note" textarea. */
    public string $clientNote = '';

    protected static string $resource = RelationResource::class;

    protected string $view = 'clients::filament.company.resources.relations.pages.view-relation';

    /**
     * v1 clients/ajax/save_client_note.
     */
    public function saveClientNote(): void
    {
        abort_unless($this->canManageNotes(), 403);

        $this->validate(['clientNote' => ['required', 'string', 'max:65535']]);

        $this->getRecord()->notes()->create([
            'company_id' => $this->getRecord()->company_id,
            'user_id'    => auth()->id(),
            'noted_at'   => now(),
            'is_private' => false,
            // notes.title is NOT NULL; v1 notes had no title, so derive one from the text.
            'title'   => Str::limit(mb_trim(strtok($this->clientNote, "\n")), 60, ''),
            'content' => $this->clientNote,
        ]);

        $this->clientNote = '';
    }

    /**
     * v1 clients/ajax/delete_client_note.
     */
    public function deleteClientNote(int $noteId): void
    {
        abort_unless($this->canManageNotes(), 403);

        // Scoped through the relation so a note of another client can never be deleted from here.
        $this->getRecord()->notes()->whereKey($noteId)->first()?->delete();
    }

    public function canManageNotes(): bool
    {
        return auth()->user()?->hasAnyRole([
            UserRole::CUSTOMER_ADMIN->value,
            ...UserRole::elevated(),
        ]) ?? false;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create_invoice')
                ->label(trans('ip.create_invoice'))
                ->icon('heroicon-o-document-plus')
                ->url(fn (): string => InvoiceResource::getUrl('create', [
                    'customer_id' => $this->getRecord()->id,
                ])),

            Action::make('create_quote')
                ->label(trans('ip.create_quote'))
                ->icon('heroicon-o-document-text')
                ->url(fn (): string => QuoteResource::getUrl('create', [
                    'customer_id' => $this->getRecord()->id,
                ])),

            EditAction::make(),

            DeleteAction::make()
                ->hidden(fn () => $this->getRecord()->hasLinkedRecords())
                ->action(function (): void {
                    try {
                        app(RelationService::class)->deleteRelation($this->getRecord());
                        $this->redirect(RelationResource::getUrl('index'));
                    } catch (RelationHasLinkedRecordsException $e) {
                        Notification::make()
                            ->title(trans('ip.cannot_delete_client_has_linked_records'))
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
