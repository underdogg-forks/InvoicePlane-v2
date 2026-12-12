{{--
    Port of the table in InvoicePlane v1.7.3 application/modules/email_templates/views/index.php
    $records: iterable<Modules\Core\Models\EmailTemplate> (the list page's Filament table records).
    v1 columns: title, type, options. v2-only column (subject) follows the v1 ones.
--}}
@php use Modules\Core\Support\LegacyFormat; @endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.title') }}</th>
        <th>{{ trans('ip.type') }}</th>
        <th>{{ trans('ip.subject') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $email_template)
        <tr wire:key="email-template-row-{{ $email_template->getKey() }}">
            <td>{{ $email_template->title }}</td>
            <td>{{ LegacyFormat::enumLabel($email_template->type) }}</td>
            <td>{{ $email_template->subject }}</td>
            <td>
                @include('core::filament.admin.partials.row-options', ['record' => $email_template])
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
