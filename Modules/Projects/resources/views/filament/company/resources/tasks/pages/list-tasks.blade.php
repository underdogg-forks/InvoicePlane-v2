{{--
    Port of InvoicePlane v1.7.3 application/modules/tasks/views/index.php
    Page class: Modules\Projects\Filament\Company\Resources\Tasks\Pages\ListTasks
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.tasks')">

        <x-core::legacy.headerbar-item>
            @if ($resource::canCreate())
                <x-core::legacy.btn variant="primary" size="sm" icon="plus" :href="$resource::getUrl('create')"
                                    aria-label="{{ trans('ip.new') }} {{ trans('ip.task') }}">
                    {{ trans('ip.new') }}
                </x-core::legacy.btn>
            @endif
        </x-core::legacy.headerbar-item>

        <x-core::legacy.headerbar-item>
            <x-core::legacy.pager />
        </x-core::legacy.headerbar-item>

    </x-core::legacy.headerbar>

    <x-core::legacy.content table>

        <x-core::legacy.alerts />

        <div id="filter_results" class="min-h-[300px]">
            @include('projects::filament.company.resources.tasks.partials.tasks-table', ['records' => $this->getTableRecords()])
        </div>

    </x-core::legacy.content>
</x-core::legacy.page>
