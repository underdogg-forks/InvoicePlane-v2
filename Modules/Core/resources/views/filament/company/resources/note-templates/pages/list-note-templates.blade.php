{{--
    v2-only resource (note templates did not exist in v1) in the v1 index layout, modelled on
    InvoicePlane v1.7.3 application/modules/email_templates/views/index.php
    Page class: Modules\Core\Filament\Company\Resources\NoteTemplates\Pages\ListNoteTemplates

    Rows are the page's Filament table records; "Delete" mounts the table's own `delete` action.
--}}
@php
    $resource = static::getResource();
@endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.note_templates')">

        <x-core::legacy.headerbar-item>
            @if ($resource::canCreate())
                <x-core::legacy.btn variant="primary" size="sm" icon="plus" :href="$resource::getUrl('create')"
                                    aria-label="{{ trans('ip.new') }} {{ $resource::getModelLabel() }}">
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

        <x-core::legacy.table striped hover>

            <thead>
            <tr>
                <th>{{ trans('ip.title') }}</th>
                <th>{{ trans('ip.body') }}</th>
                <th>{{ trans('ip.options') }}</th>
            </tr>
            </thead>

            <tbody>
            @forelse ($this->getTableRecords() as $noteTemplate)
                <tr wire:key="note-template-row-{{ $noteTemplate->getKey() }}">
                    <td>{{ $noteTemplate->template_title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit((string) $noteTemplate->template_body, 50) }}</td>
                    <td>
                        <x-core::legacy.options>
                            @if ($resource::canEdit($noteTemplate))
                                <x-core::legacy.options-item icon="edit" :href="$resource::getUrl('edit', ['record' => $noteTemplate])">
                                    {{ trans('ip.edit') }}
                                </x-core::legacy.options-item>
                            @endif
                            @if ($resource::canDelete($noteTemplate))
                                <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $noteTemplate->getKey() }}')">
                                    {{ trans('ip.delete') }}
                                </x-core::legacy.options-item>
                            @endif
                        </x-core::legacy.options>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
                </tr>
            @endforelse
            </tbody>

        </x-core::legacy.table>

    </x-core::legacy.content>
</x-core::legacy.page>
