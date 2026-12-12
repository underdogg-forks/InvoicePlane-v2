{{--
    Port of InvoicePlane v1.7.3 application/modules/clients/views/partial_notes.php
    $clientNotes: iterable<Modules\Core\Models\Note>
--}}
@foreach ($clientNotes as $clientNote)
    <div class="panel panel-default small mb-[15px] rounded-[4px] border border-[#ddd] text-[12px]" wire:key="client-note-{{ $clientNote->getKey() }}">
        <div class="panel-body p-[15px]">
            {!! nl2br(e($clientNote->content)) !!}
        </div>
        <div class="panel-footer flex items-center justify-between rounded-b-[3px] border-t border-[#ddd] bg-[#f5f5f5] px-[15px] py-[10px] text-[#777]">
            <span>{{ \Modules\Core\Support\LegacyFormat::date($clientNote->noted_at) }}</span>
            @if ($this->canManageNotes())
                <span class="delete_client_note cursor-pointer text-[#d9534f]" data-id="{{ $clientNote->getKey() }}"
                      wire:click="deleteClientNote({{ $clientNote->getKey() }})"
                      wire:confirm="{{ trans('ip.delete_record_warning') }}">
                    <x-core::legacy.icon name="trash-o" /> {{ trans('ip.delete') }}
                </span>
            @endif
        </div>
    </div>
@endforeach
