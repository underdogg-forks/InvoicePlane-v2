{{--
    Port of InvoicePlane v1.7.3 application/modules/tasks/views/form.php
    Shared by the create and edit pages (v1 used one form view for both).

    $submit: Livewire method that persists the form ("create" / "save").
    Every input is the resource's own Filament form field (TaskForm), placed into the v1
    panels: task name, description, price, tax rate, finish date, status on the left, the
    project select under "Extra information" on the right. The v2-only task number sits at the
    top of the left panel.

    v1 made an invoiced task (status 4) read-only: warning alert, all inputs disabled, Save
    hidden. v2 knows a task is invoiced by an invoice item pointing at it (EditTask::isInvoiced()).
--}}
@php
    $resource = static::getResource();
    $task = $submit === 'save' ? $this->getRecord() : null;
    $readonly = $task && $this->isInvoiced();
@endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit" id="task-form">

        <x-core::legacy.headerbar :title="trans('ip.tasks_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" :hide-submit="$readonly" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            @if ($readonly)
                <x-core::legacy.alert type="warning" class="small text-[85%]">{{ trans('ip.info_task_readonly') }}</x-core::legacy.alert>
            @endif

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" sm="6">
                    <x-core::legacy.panel>
                        <x-slot:heading>
                            @if ($task)
                                #{{ $task->getKey() }}&nbsp;{{ $task->task_name }}
                            @else
                                {{ trans('ip.new_task') }}
                            @endif
                        </x-slot:heading>

                        <x-core::legacy.field name="task_number" />
                        <x-core::legacy.field name="task_name" />
                        <x-core::legacy.field name="description" />
                        <x-core::legacy.field name="task_price" />
                        <x-core::legacy.field name="tax_rate_id" />
                        <x-core::legacy.field name="due_at" />
                        <x-core::legacy.field name="task_status" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>

                <x-core::legacy.col xs="12" sm="6">
                    <x-core::legacy.panel :heading="trans('ip.extra_information')">
                        <x-core::legacy.field name="project_id" no-margin />
                    </x-core::legacy.panel>
                </x-core::legacy.col>
            </x-core::legacy.row>

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
