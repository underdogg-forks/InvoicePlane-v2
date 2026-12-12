{{--
    The "from_date" / "to_date" form groups shared by the v1 report option forms
    (reports/views/{payment_history,sales_by_client,sales_by_year,invoices_per_client}_index.php).
    v1 used a jQuery datepicker text input with a calendar add-on; the browser's own date
    input (which carries its own calendar button) replaces it.
--}}
<x-core::legacy.form-group :label="trans('ip.from_date')" for="from_date" error="from_date" class="has-feedback">
    <x-core::legacy.input type="date" name="from_date" id="from_date" wire:model="from_date" />
</x-core::legacy.form-group>

<x-core::legacy.form-group :label="trans('ip.to_date')" for="to_date" error="to_date" class="has-feedback">
    <x-core::legacy.input type="date" name="to_date" id="to_date" wire:model="to_date" />
</x-core::legacy.form-group>
