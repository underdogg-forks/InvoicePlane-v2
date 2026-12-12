{{--
    Port of InvoicePlane v1.7.3 application/modules/tasks/views/partial_tasks_table.php
    $records:  iterable<Modules\Projects\Models\Task>
    $embedded: true when rendered outside the list page (links only, no Filament table actions).

    Status labels use v1's Mdl_Tasks::statuses() classes (not started = draft, in progress =
    viewed, complete = sent, invoiced/paid = paid); the v2-only statuses "open" and "cancelled"
    use draft / canceled. "Delete" is the resource table's own Filament action (TasksTable).
--}}
@php
    use Modules\Core\Support\LegacyFormat;
    use Modules\Projects\Enums\TaskStatus;
    use Modules\Projects\Filament\Company\Resources\Projects\ProjectResource;
    use Modules\Projects\Filament\Company\Resources\Tasks\TaskResource;

    $embedded = $embedded ?? false;
    $statusClasses = ['not_started' => 'draft', 'open' => 'draft', 'in_progress' => 'viewed', 'completed' => 'sent', 'paid' => 'paid', 'cancelled' => 'canceled'];
@endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.status') }}</th>
        <th>{{ trans('ip.task_name') }}</th>
        <th>{{ trans('ip.task_finish_date') }}</th>
        <th>{{ trans('ip.project') }}</th>
        <th class="amount last">{{ trans('ip.task_price') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $task)
        @php
            $canEdit = TaskResource::canEdit($task);
            $isOverdue = $task->due_at?->isPast() && $task->task_status !== TaskStatus::COMPLETED;
        @endphp
        {{-- Same row key as a Filament table row ("<component id>.table.records.<key>"). --}}
        <tr wire:key="{{ $embedded ? 'task-row-' . $task->getKey() : $this->getId() . '.table.records.' . $task->getKey() }}">
            <td>
                <x-core::legacy.label :status="$statusClasses[LegacyFormat::enumValue($task->task_status)] ?? 'default'">
                    {{ LegacyFormat::enumLabel($task->task_status) }}
                </x-core::legacy.label>
            </td>
            <td>
                @if ($canEdit)
                    <a href="{{ TaskResource::getUrl('edit', ['record' => $task]) }}"><x-core::legacy.icon name="edit" /> {{ $task->task_name }}</a>
                @else
                    {{ $task->task_name }}
                @endif
            </td>
            <td>
                <div @class(['text-danger text-[#a94442]' => $isOverdue])>{{ LegacyFormat::date($task->due_at) }}</div>
            </td>
            <td>
                @if ($task->project)
                    <a href="{{ ProjectResource::getUrl('view', ['record' => $task->project]) }}">{{ $task->project->project_name }}</a>
                @endif
            </td>
            <td class="amount last">{{ LegacyFormat::currency($task->task_price) }}</td>
            <td>
                <x-core::legacy.options>
                    @if ($canEdit)
                        <x-core::legacy.options-item icon="edit" :href="TaskResource::getUrl('edit', ['record' => $task])" title="{{ trans('ip.edit') }}">
                            {{ trans('ip.edit') }}
                        </x-core::legacy.options-item>
                    @endif
                    @if (! $embedded && TaskResource::canDelete($task))
                        <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $task->getKey() }}')">
                            {{ trans('ip.delete') }}
                        </x-core::legacy.options-item>
                    @endif
                </x-core::legacy.options>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
