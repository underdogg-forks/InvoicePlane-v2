{{--
    Port of InvoicePlane v1.7.3 application/modules/projects/views/form.php
    Shared by the create and edit pages (v1 used one form view for both).

    $submit: Livewire method that persists the form ("create" / "save").
    Every input is the resource's own Filament form field (ProjectForm). v1 had two inputs —
    project name and client — directly in "#content" (no panels); the v2-only fields (project
    number, status, start / end date, description) follow them. The v1 "permissive client
    search" toggle has no v2 counterpart and is omitted (the client select is searchable).
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.projects_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>

            <x-core::legacy.alerts />

            <x-core::legacy.field name="project_name" />
            <x-core::legacy.field name="customer_id" />

            <x-core::legacy.row>
                <x-core::legacy.col xs="12" sm="6">
                    <x-core::legacy.field name="project_number" />
                </x-core::legacy.col>
                <x-core::legacy.col xs="12" sm="6">
                    <x-core::legacy.field name="project_status" />
                </x-core::legacy.col>
                <x-core::legacy.col xs="12" sm="6">
                    <x-core::legacy.field name="start_at" />
                </x-core::legacy.col>
                <x-core::legacy.col xs="12" sm="6">
                    <x-core::legacy.field name="end_at" />
                </x-core::legacy.col>
            </x-core::legacy.row>

            <x-core::legacy.field name="description" no-margin />

        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
