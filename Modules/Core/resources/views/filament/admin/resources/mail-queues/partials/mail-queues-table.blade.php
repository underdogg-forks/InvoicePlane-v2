{{--
    v2-only resource in the v1 index table pattern (InvoicePlane v1.7.3
    application/modules/tax_rates/views/index.php).
    $records: iterable<Modules\Core\Models\MailQueue> (the list page's Filament table records).
    The resource table has no delete row action, so the Options dropdown only offers Edit.
--}}
@php use Modules\Core\Support\LegacyFormat; @endphp
<x-core::legacy.table striped hover>
    <thead>
    <tr>
        <th>{{ trans('ip.id') }}</th>
        <th>{{ trans('ip.subject') }}</th>
        <th>{{ trans('ip.from_email') }}</th>
        <th>{{ trans('ip.to_email') }}</th>
        <th>{{ trans('ip.type') }}</th>
        <th>{{ trans('ip.sent') }}</th>
        <th>{{ trans('ip.errors') }}</th>
        <th>{{ trans('ip.options') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($records as $mail)
        <tr wire:key="mail-queue-row-{{ $mail->getKey() }}">
            <td>{{ $mail->getKey() }}</td>
            <td>{{ $mail->subject }}</td>
            <td>{{ $mail->from }}</td>
            <td>{{ $mail->to }}</td>
            <td>{{ LegacyFormat::enumLabel($mail->type) }}</td>
            <td>
                @if ($mail->is_sent)
                    <x-core::legacy.label status="sent">{{ LegacyFormat::date($mail->sent_at) ?: trans('ip.yes') }}</x-core::legacy.label>
                @else
                    <x-core::legacy.label status="draft">{{ trans('ip.no') }}</x-core::legacy.label>
                @endif
            </td>
            <td>{{ $mail->error }}</td>
            <td>
                @include('core::filament.admin.partials.row-options', ['record' => $mail, 'delete' => false])
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center text-[#777]">{{ trans('ip.no_records') }}</td>
        </tr>
    @endforelse
    </tbody>
</x-core::legacy.table>
