{{--
    Port of InvoicePlane v1.7.3 application/modules/projects/views/partial_projects_table.php
    $records:  iterable<Modules\Projects\Models\Project>
    $embedded: true when rendered outside the list page (links only, no Filament table actions).

    v1 columns: project name, client name, options. The v2-only columns (status, start / end date)
    sit between the client and the options column. Row actions other than "edit" are the
    resource table's own Filament actions (ProjectsTable), mounted with mountTableAction.
--}}
@php
    use Modules\Core\Enums\Permission;
    use Modules\Core\Support\LegacyFormat;
    use Modules\Projects\Filament\Company\Resources\Projects\ProjectResource;

    $embedded = $embedded ?? false;
    $user = auth()->user();
    // v1 status label colours for the v2 project statuses.
    $statusClasses = ['planned' => 'draft', 'active' => 'sent', 'completed' => 'paid', 'on_hold' => 'viewed', 'cancelled' => 'canceled'];
@endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.project_name') }}</th>
        <th>{{ trans('ip.client_name') }}</th>
        <th>{{ trans('ip.status') }}</th>
        <th>{{ trans('ip.start_at') }}</th>
        <th>{{ trans('ip.end_at') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $project)
        {{-- Same row key as a Filament table row ("<component id>.table.records.<key>"). --}}
        <tr wire:key="{{ $embedded ? 'project-row-' . $project->getKey() : $this->getId() . '.table.records.' . $project->getKey() }}">
            <td><a href="{{ ProjectResource::getUrl('view', ['record' => $project]) }}">{{ $project->project_name }}</a></td>
            <td>{{ $project->customer?->company_name ?? trans('ip.none') }}</td>
            <td>
                <x-core::legacy.label :status="$statusClasses[LegacyFormat::enumValue($project->project_status)] ?? 'default'">
                    {{ LegacyFormat::enumLabel($project->project_status) }}
                </x-core::legacy.label>
            </td>
            <td>{{ LegacyFormat::date($project->start_at) }}</td>
            <td>{{ LegacyFormat::date($project->end_at) }}</td>
            <td>
                <x-core::legacy.options>
                    @if (ProjectResource::canEdit($project))
                        <x-core::legacy.options-item icon="edit" :href="ProjectResource::getUrl('edit', ['record' => $project])">
                            {{ trans('ip.edit') }}
                        </x-core::legacy.options-item>
                    @endif
                    @unless ($embedded)
                        @if ($user?->can(Permission::CREATE_INVOICES->value))
                            <x-core::legacy.options-item icon="money" wire:click="mountTableAction('bill_tasks', '{{ $project->getKey() }}')">
                                {{ trans('ip.bill_tasks') }}
                            </x-core::legacy.options-item>
                        @endif
                        @if (ProjectResource::canDelete($project))
                            <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $project->getKey() }}')">
                                {{ trans('ip.delete') }}
                            </x-core::legacy.options-item>
                        @endif
                    @endunless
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
