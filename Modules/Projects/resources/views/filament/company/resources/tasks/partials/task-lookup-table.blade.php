{{--
    Port of InvoicePlane v1.7.3 application/modules/tasks/views/partial_task_table_modal.php
    The table inside the v1 "Add task" picker (tasks/modal_task_lookups.php) of the invoice
    item table. The modal itself (title, Submit / Cancel, adding the picked tasks as invoice
    items) belongs to the invoice screen; this partial only renders the selectable rows.

    $tasks: iterable<Modules\Projects\Models\Task>
    $model: optional Livewire property the checkboxes bind to (array of task ids);
            without it the checkboxes are plain inputs named "task_ids[]" as in v1.
--}}
@php
    use Modules\Core\Support\LegacyFormat;

    $model = $model ?? null;
@endphp
<x-core::legacy.table striped hover bordered no-margin id="tasks_table">
    <tr>
        <th>&nbsp;</th>
        <th>{{ trans('ip.project_name') }}</th>
        <th>{{ trans('ip.task_name') }}</th>
        <th>{{ trans('ip.task_finish_date') }}</th>
        <th>{{ trans('ip.task_description') }}</th>
        <th class="amount">{{ trans('ip.task_price') }}</th>
    </tr>
    @foreach ($tasks as $task)
        {{-- v1: a click anywhere on the row toggles its checkbox. --}}
        <tr class="task-row cursor-pointer" x-data
            x-on:click="if ($event.target.type !== 'checkbox') { $el.querySelector('input[type=checkbox]').click() }">
            <td class="text-left">
                <input type="checkbox" class="modal-task-id" name="task_ids[]" id="task-id-{{ $task->getKey() }}"
                       value="{{ $task->getKey() }}" @if ($model) wire:model="{{ $model }}" @endif>
            </td>
            <td class="whitespace-nowrap text-left">
                <b>{{ $task->project?->project_name }}</b>
            </td>
            <td>
                <b>{{ $task->task_name }}</b>
            </td>
            <td>
                <b>{{ LegacyFormat::date($task->due_at) }}</b>
            </td>
            <td>
                {!! nl2br(e($task->description)) !!}
            </td>
            <td class="amount">
                {{ LegacyFormat::currency($task->task_price) }}
            </td>
        </tr>
    @endforeach
</x-core::legacy.table>
