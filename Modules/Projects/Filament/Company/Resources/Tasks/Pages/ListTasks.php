<?php

namespace Modules\Projects\Filament\Company\Resources\Tasks\Pages;

use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Projects\Filament\Company\Resources\Tasks\TaskResource;
use Modules\Projects\Models\Task;

/**
 * v1 tasks/index: headerbar with "New" and the pager above the striped task table.
 */
class ListTasks extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = TaskResource::class;

    protected string $view = 'projects::filament.company.resources.tasks.pages.list-tasks';

    /**
     * The v1 headerbar links straight to the create page; no modal create action.
     *
     * @return array<\Filament\Actions\Action>
     */
    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getTableQuery(): Builder|Relation|null
    {
        /** @var Builder $query */
        $query = Task::query()
            ->orderByRaw("
                CASE task_status
                    WHEN 'not_started' THEN 1
                    WHEN 'open' THEN 2
                    WHEN 'in_progress' THEN 3
                    WHEN 'completed' THEN 4
                    WHEN 'paid' THEN 5
                    WHEN 'cancelled' THEN 6
                    ELSE 7
                END
            ")
            ->orderBy('due_at', 'asc');

        /* @phpstan-ignore-next-line */
        return $query;
    }
}
