{{--
    Port of InvoicePlane v1.7.3 application/modules/invoices/views/modal_create_credit.php
    (the part below the password input). Rendered inside the Filament action modal of
    Modules\Invoices\Filament\Company\Actions\CreateCreditInvoiceAction.

    $invoice: Modules\Invoices\Models\Invoice — the invoice being credited.
--}}
@php use Modules\Core\Support\LegacyFormat; @endphp
<div class="text-[14px] leading-[1.428571429] text-[#333]">
    <p class="mb-[10px]"><strong>{{ trans('ip.credit_invoice_details') }}</strong></p>
    <ul class="mb-[10px] list-disc pl-[40px]">
        <li>{{ trans('ip.client') }}: {{ $invoice->customer?->company_name }}</li>
        <li>{{ trans('ip.credit_invoice_date') }}: {{ LegacyFormat::date(now()) }}</li>
        <li>{{ trans('ip.invoice_group') }}: {{ $invoice->numbering?->name }}</li>
    </ul>
    <x-core::legacy.alert type="danger" no-margin>
        {!! trans('ip.create_credit_invoice_alert') !!}
    </x-core::legacy.alert>
</div>
