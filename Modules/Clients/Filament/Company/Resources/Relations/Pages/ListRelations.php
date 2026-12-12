<?php

namespace Modules\Clients\Filament\Company\Resources\Relations\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Modules\Clients\Enums\RelationStatus;
use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 clients/index: headerbar with "New", pager and the Active / Inactive / All
 * switch, above the striped client table.
 */
class ListRelations extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = RelationResource::class;

    protected string $view = 'clients::filament.company.resources.relations.pages.list-relations';

    /**
     * v1 "clients/status/{active|inactive|all}" — implemented as Filament list tabs so the
     * choice composes with the table's search, sort and pagination.
     *
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        return [
            'active' => Tab::make(trans('ip.active'))
                ->modifyQueryUsing(fn (Builder $query) => $query->where('relation_status', RelationStatus::ACTIVE->value)),
            'inactive' => Tab::make(trans('ip.inactive'))
                ->modifyQueryUsing(fn (Builder $query) => $query->where('relation_status', RelationStatus::INACTIVE->value)),
            'all' => Tab::make(trans('ip.all')),
        ];
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return 'active';
    }

    /**
     * The v1 headerbar links straight to the create page; no modal create action.
     *
     * @return array<\Filament\Actions\Action>
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
