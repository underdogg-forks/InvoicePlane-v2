{{--
    Port of InvoicePlane v1.7.3 application/modules/reports/views/sales_by_year_index.php (report options)
    and application/views/reports/sales_by_year.php (report output).
    Page class: Modules\Core\Filament\Company\Pages\Reports\SalesByYear
--}}
@php use Modules\Core\Support\LegacyFormat; @endphp
<x-core::legacy.page>
    <x-core::legacy.report-options :title="trans('ip.sales_by_date')">
        @include('core::filament.company.pages.reports.partials.date-range')

        <div class="clearfix mb-[15px] flex flex-wrap gap-[10px]">
            <x-core::legacy.form-group :label="trans('ip.min_quantity')" for="minQuantity" error="minQuantity" no-margin class="w-full lg:w-[150px]">
                <x-core::legacy.input type="number" id="minQuantity" name="minQuantity" min="0" wire:model="minQuantity" />
            </x-core::legacy.form-group>

            <x-core::legacy.form-group :label="trans('ip.max_quantity')" for="maxQuantity" error="maxQuantity" no-margin class="w-full lg:w-[150px]">
                <x-core::legacy.input type="number" id="maxQuantity" name="maxQuantity" min="0" wire:model="maxQuantity" />
            </x-core::legacy.form-group>
        </div>

        <x-core::legacy.form-group>
            <div class="checkbox">
                <label for="checkboxTax" class="inline-flex cursor-pointer items-center gap-[6px] font-normal">
                    <input type="checkbox" id="checkboxTax" name="checkboxTax" wire:model="checkboxTax"
                           class="h-[13px] w-[13px] rounded-[2px] border-[#999] text-[#2C8EDD] focus:ring-0">
                    {{ trans('ip.values_with_taxes') }}
                </label>
            </div>
        </x-core::legacy.form-group>
    </x-core::legacy.report-options>

    @if ($ran)
        @php $results = $this->results(); @endphp
        <x-core::legacy.report :title="trans('ip.sales_by_date')" :period="$this->period()" :empty="$results->isEmpty()"
                               class="[&_td]:!border-b-0 [&_td]:text-center [&_th]:!border-b-0 [&_th]:text-center">
            <tr>
                <th class="w-[15%]">{{ trans('ip.vat_id') }}</th>
                <th class="w-[50%]">{{ trans('ip.name') }}</th>
                <th class="w-[15%]">{{ trans('ip.period') }}</th>
                <th class="w-[20%]">{{ trans('ip.quantity') }}</th>
            </tr>

            <tr><td colspan="4"><hr class="!my-[8px] !border-[#333]"></td></tr>

            @foreach ($results as $result)
                <tr class="report-client" data-client-id="{{ $result['client_id'] }}">
                    <td>{{ $result['vat_id'] }}</td>
                    <td rowspan="{{ count($result['quarters']) + 1 }}" class="align-top">{{ $result['name'] }}</td>
                    <td>{{ trans('ip.annual') }}</td>
                    <td class="report-annual">{{ LegacyFormat::currency($result['total']) }}</td>
                </tr>
                @foreach ($result['quarters'] as $quarter => $value)
                    <tr data-quarter="{{ $quarter }}">
                        <td>&nbsp;</td>
                        <td>{{ $quarter }}</td>
                        <td>{{ $value > 0 ? LegacyFormat::currency($value) : '' }}</td>
                    </tr>
                @endforeach
                <tr><td colspan="4"><hr class="!my-[8px] !border-[#333]"></td></tr>
            @endforeach
        </x-core::legacy.report>
    @endif
</x-core::legacy.page>
