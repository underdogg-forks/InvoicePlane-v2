{{--
    Port of InvoicePlane v1.7.3 application/modules/projects/views/view.php
    Page class: Modules\Projects\Filament\Company\Resources\Projects\Pages\ViewProject

    v1 layout: client panel (name + address) on the left, the project's task table on the right.
    v2-only project data (number, status, start / end date, description) is shown in a second
    panel under the client panel; the task table additionally has the task price column and a
    total row.
--}}
@php
    use Modules\Core\Support\LegacyFormat;
    use Modules\Projects\Enums\TaskStatus;
    use Modules\Projects\Filament\Company\Resources\Projects\ProjectResource;
    use Modules\Projects\Filament\Company\Resources\Tasks\TaskResource;

    /** @var \Modules\Projects\Models\Project $project */
    $project = $this->getRecord();
    $client = $project->customer;
    $address = $client?->primaryAddress ?? $client?->addresses()->first();
    $tasks = $project->tasks()->orderBy('due_at')->get();

    // v1 Mdl_Tasks::statuses() label classes, extended to the v2-only statuses.
    $taskStatusClasses = ['not_started' => 'draft', 'open' => 'draft', 'in_progress' => 'viewed', 'completed' => 'sent', 'paid' => 'paid', 'cancelled' => 'canceled'];
    $projectStatusClasses = ['planned' => 'draft', 'active' => 'sent', 'completed' => 'paid', 'on_hold' => 'viewed', 'cancelled' => 'canceled'];
@endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="$project->project_name">
        <x-core::legacy.headerbar-item>
            <x-core::legacy.btn-group class="btn-group-sm">
                @if (TaskResource::canCreate())
                    <x-core::legacy.btn size="sm" icon="check-square-o" :href="TaskResource::getUrl('create', ['project_id' => $project->getKey()])">
                        {{ trans('ip.new_task') }}
                    </x-core::legacy.btn>
                @endif
                @if (ProjectResource::canEdit($project))
                    <x-core::legacy.btn size="sm" icon="edit" :href="ProjectResource::getUrl('edit', ['record' => $project])">
                        {{ trans('ip.edit') }}
                    </x-core::legacy.btn>
                @endif
                @if (ProjectResource::canDelete($project))
                    <x-core::legacy.btn size="sm" variant="danger" icon="trash-o" wire:click="mountAction('delete')">
                        {{ trans('ip.delete') }}
                    </x-core::legacy.btn>
                @endif
            </x-core::legacy.btn-group>
        </x-core::legacy.headerbar-item>
    </x-core::legacy.headerbar>

    <x-core::legacy.content>

        <x-core::legacy.alerts />

        <x-core::legacy.row>
            <x-core::legacy.col xs="12" md="4">

                @if ($client)
                    <x-core::legacy.panel>
                        <x-slot:heading>
                            <strong>{{ $client->company_name }}</strong>
                        </x-slot:heading>

                        {{-- v1 clients/partial_client_address.php --}}
                        <div class="client-address">
                            @if ($address)
                                @if ($address->address_1)<span class="client-address-street-line">{{ trim($address->address_1 . ' ' . $address->number) }}<br></span>@endif
                                @if ($address->address_2)<span class="client-address-street-line">{{ $address->address_2 }}<br></span>@endif
                                <span class="client-adress-town-line">{{ trim(collect([$address->city, $address->state_or_province, $address->postal_code])->filter()->implode(' ')) }}</span>
                                @if ($address->country)<br><span class="client-adress-country-line">{{ $address->country }}</span>@endif
                            @endif
                        </div>
                    </x-core::legacy.panel>
                @else
                    <x-core::legacy.alert type="info">{{ trans('ip.alert_no_client_assigned') }}</x-core::legacy.alert>
                @endif

                <x-core::legacy.panel :heading="trans('ip.details')" flush>
                    <x-core::legacy.table no-margin :responsive="false" id="project_details">
                        @if ($project->project_number)
                            <tr>
                                <th>{{ trans('ip.project_number') }}</th>
                                <td>{{ $project->project_number }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>{{ trans('ip.status') }}</th>
                            <td>
                                <x-core::legacy.label :status="$projectStatusClasses[LegacyFormat::enumValue($project->project_status)] ?? 'default'">
                                    {{ LegacyFormat::enumLabel($project->project_status) }}
                                </x-core::legacy.label>
                            </td>
                        </tr>
                        <tr>
                            <th>{{ trans('ip.start_at') }}</th>
                            <td>{{ LegacyFormat::date($project->start_at) }}</td>
                        </tr>
                        <tr>
                            <th>{{ trans('ip.end_at') }}</th>
                            <td>{{ LegacyFormat::date($project->end_at) }}</td>
                        </tr>
                        @if (filled($project->description))
                            <tr>
                                <th>{{ trans('ip.description') }}</th>
                                <td>{!! nl2br(e($project->description)) !!}</td>
                            </tr>
                        @endif
                    </x-core::legacy.table>
                </x-core::legacy.panel>

            </x-core::legacy.col>
            <x-core::legacy.col xs="12" md="8">

                <x-core::legacy.panel :heading="trans('ip.tasks')" flush body-class="no-padding">
                    <x-core::legacy.table striped hover no-margin id="project_tasks">
                        <thead>
                        <tr>
                            <th>{{ trans('ip.task_name') }}</th>
                            <th>{{ trans('ip.status') }}</th>
                            <th>{{ trans('ip.task_finish_date') }}</th>
                            <th>{{ trans('ip.project') }}</th>
                            <th class="amount last">{{ trans('ip.task_price') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($tasks as $task)
                            @php $isOverdue = $task->due_at?->isPast() && $task->task_status !== TaskStatus::COMPLETED; @endphp
                            <tr>
                                <td>
                                    @if (TaskResource::canEdit($task))
                                        <a href="{{ TaskResource::getUrl('edit', ['record' => $task]) }}">{{ $task->task_name }}</a>
                                    @else
                                        {{ $task->task_name }}
                                    @endif
                                </td>
                                <td>
                                    <x-core::legacy.label :status="$taskStatusClasses[LegacyFormat::enumValue($task->task_status)] ?? 'default'">
                                        {{ LegacyFormat::enumLabel($task->task_status) }}
                                    </x-core::legacy.label>
                                </td>
                                <td>
                                    <span @class(['text-danger text-[#a94442]' => $isOverdue])>{{ LegacyFormat::date($task->due_at) }}</span>
                                </td>
                                <td>
                                    @if (ProjectResource::canEdit($project))
                                        <a href="{{ ProjectResource::getUrl('edit', ['record' => $project]) }}">{{ $project->project_name }}</a>
                                    @else
                                        {{ $project->project_name }}
                                    @endif
                                </td>
                                <td class="amount last">{{ LegacyFormat::currency($task->task_price) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        @if ($tasks->isNotEmpty())
                            <tfoot>
                            <tr>
                                <th colspan="4" class="!text-right">{{ trans('ip.total') }}</th>
                                <th class="amount last" id="project_tasks_total">{{ LegacyFormat::currency($tasks->sum('task_price')) }}</th>
                            </tr>
                            </tfoot>
                        @endif
                    </x-core::legacy.table>

                    @if ($tasks->isEmpty())
                        <div class="panel-body p-[15px]">
                            <x-core::legacy.alert type="info" no-margin>{{ trans('ip.alert_no_tasks_found') }}</x-core::legacy.alert>
                        </div>
                    @endif
                </x-core::legacy.panel>

            </x-core::legacy.col>
        </x-core::legacy.row>

    </x-core::legacy.content>
</x-core::legacy.page>
