<?php

namespace Modules\Clients\Filament\Company\Resources\Relations\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
use Modules\Clients\Services\RelationService;
use Modules\Core\Filament\Concerns\HasLegacyLayout;

/**
 * v1 clients/form (create).
 */
class CreateRelation extends CreateRecord
{
    use HasLegacyLayout;

    protected static string $resource = RelationResource::class;

    protected string $view = 'clients::filament.company.resources.relations.pages.create-relation';

    protected function handleRecordCreation(array $data): Model
    {
        return app(RelationService::class)->createRelation($data);
    }
}
