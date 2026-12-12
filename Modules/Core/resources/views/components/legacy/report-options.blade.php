{{--
    v1 reports "*_index.php" shell: headerbar with the report name and the centred
    "#report_options" panel whose form runs the report (Livewire `runReport`).
    The slot holds the report's own option fields; the "Run Report" button is added here.
    The whole block is left out of the print-out.
--}}
@props(['title', 'spacedIcon' => true])
<x-core::legacy.headerbar :title="$title" class="print:hidden" />

<x-core::legacy.content class="print:hidden">
    <x-core::legacy.row>
        <x-core::legacy.col xs="12" md="6" class="lg:col-start-4">

            <x-core::legacy.alerts />

            <x-core::legacy.panel id="report_options">
                <x-slot:heading>
                    <span><x-core::legacy.icon name="print" @class(['fa-margin mr-[5px]' => $spacedIcon]) /> {{ trans('ip.report_options') }}</span>
                </x-slot:heading>

                <form method="post" wire:submit="runReport" class="m-0">
                    {{ $slot }}

                    <x-core::legacy.btn type="submit" variant="success" name="btn_submit" value="1"
                                        wire:loading.attr="disabled" wire:target="runReport">
                        {{ trans('ip.run_report') }}
                    </x-core::legacy.btn>
                </form>
            </x-core::legacy.panel>

        </x-core::legacy.col>
    </x-core::legacy.row>
</x-core::legacy.content>
