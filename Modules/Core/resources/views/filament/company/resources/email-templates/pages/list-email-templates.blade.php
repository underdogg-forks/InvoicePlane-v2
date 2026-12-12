{{--
    Port of InvoicePlane v1.7.3 application/modules/email_templates/views/index.php
    Page class: Modules\Core\Filament\Company\Resources\EmailTemplates\Pages\ListEmailTemplates

    Rows are the page's Filament table records; "Delete" mounts the table's own `delete`
    action (Filament confirmation modal instead of v1's confirm()).
--}}
@php
    use Modules\Core\Support\LegacyFormat;

    $resource = static::getResource();
@endphp
<x-core::legacy.page>
    <x-core::legacy.headerbar :title="trans('ip.email_templates')">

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
                <th>{{ trans('ip.type') }}</th>
                <th>{{ trans('ip.options') }}</th>
            </tr>
            </thead>

            <tbody>
            @forelse ($this->getTableRecords() as $emailTemplate)
                <tr wire:key="email-template-row-{{ $emailTemplate->getKey() }}">
                    <td>{{ $emailTemplate->title }}</td>
                    <td>{{ LegacyFormat::enumLabel($emailTemplate->type) }}</td>
                    <td>
                        <x-core::legacy.options>
                            @if ($resource::canEdit($emailTemplate))
                                <x-core::legacy.options-item icon="edit" :href="$resource::getUrl('edit', ['record' => $emailTemplate])">
                                    {{ trans('ip.edit') }}
                                </x-core::legacy.options-item>
                            @endif
                            @if ($resource::canDelete($emailTemplate))
                                <x-core::legacy.options-item icon="trash-o" wire:click="mountTableAction('delete', '{{ $emailTemplate->getKey() }}')">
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
