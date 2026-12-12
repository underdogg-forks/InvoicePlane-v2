<?php

namespace Modules\Projects\Filament\Company\Widgets;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Modules\Core\Helpers\EnumHelper;
use Modules\Projects\Enums\ProjectStatus;
use Modules\Projects\Filament\Company\Resources\Projects\ProjectResource;
use Modules\Projects\Models\Project;

class RecentProjectsWidget extends TableWidget
{
    protected static ?string $heading = 'Recent Projects';

    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        // Each row links to the project's page (v1 projects/view).
        return parent::table($table)
            ->recordUrl(fn (Project $record): string => ProjectResource::getUrl('view', ['record' => $record]));
    }

    protected function getTableQuery(): Builder|Relation|null
    {
        /** @var Builder<Project> $query */
        $query = Project::query()->latest('id')->limit(10);

        return $query;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('project_name')->label(trans('ip.project_name')),
            TextColumn::make('customer.company_name')->label(trans('ip.customer_name')),
            TextColumn::make('project_status')
                ->label(trans('ip.project_status'))
                ->badge()
                ->formatStateUsing(fn ($state) => ($enum = EnumHelper::safeEnum(ProjectStatus::class, $state)) && method_exists($enum, 'label') ? $enum->label() : '-')
                ->color(fn ($state) => ($enum = EnumHelper::safeEnum(ProjectStatus::class, $state)) && method_exists($enum, 'color') ? $enum->color() : 'secondary'),
        ];
    }
}
