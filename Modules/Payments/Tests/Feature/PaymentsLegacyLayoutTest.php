<?php

namespace Modules\Payments\Tests\Feature;

use Livewire\Livewire;
use Modules\Clients\Models\Relation;
use Modules\Core\Tests\AbstractCompanyPanelTestCase;
use Modules\Invoices\Models\Invoice;
use Modules\Payments\Enums\PaymentMethod;
use Modules\Payments\Enums\PaymentStatus;
use Modules\Payments\Filament\Company\Resources\Payments\Pages\CreatePayment;
use Modules\Payments\Filament\Company\Resources\Payments\Pages\EditPayment;
use Modules\Payments\Filament\Company\Resources\Payments\Pages\ListPayments;
use Modules\Payments\Filament\Company\Resources\Payments\PaymentResource;
use Modules\Payments\Models\Payment;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

/**
 * The payments screens are ports of the InvoicePlane v1.7.3 views
 * (payments/index, payments/partial_payments_table, payments/form).
 */
#[CoversClass(ListPayments::class)]
#[CoversClass(CreatePayment::class)]
#[CoversClass(EditPayment::class)]
class PaymentsLegacyLayoutTest extends AbstractCompanyPanelTestCase
{
    #[Test]
    #[Group('legacy-layout')]
    public function it_renders_the_legacy_payments_table_with_a_link_to_the_create_page(): void
    {
        /* Arrange */
        $payment = $this->createPayment(['notes' => 'Paid by wire']);

        /* Act */
        $component = Livewire::actingAs($this->user)->test(ListPayments::class);

        /* Assert */
        $component
            ->assertSuccessful()
            ->assertActionDoesNotExist('create')
            ->assertSeeHtml('id="headerbar"')
            ->assertSeeHtml('id="filter_results"')
            ->assertSeeHtml('href="' . PaymentResource::getUrl('create') . '"')
            ->assertSeeHtml('href="' . PaymentResource::getUrl('edit', ['record' => $payment]) . '"')
            ->assertSee($payment->invoice->invoice_number)
            ->assertSee($payment->customer->company_name)
            ->assertSee(PaymentMethod::BANK_TRANSFER->label())
            ->assertSee('Paid by wire')
            ->assertSeeHtml("mountTableAction('delete', '{$payment->id}')");
    }

    #[Test]
    #[Group('legacy-layout')]
    public function it_renders_the_embedded_payments_table_with_links_only(): void
    {
        /* Arrange */
        $payment = $this->createPayment();
        $this->actingAs($this->user);

        /* Act */
        $html = view('payments::filament.company.resources.payments.partials.payments-table', [
            'records'  => Payment::query()->with(['invoice.customer', 'customer'])->get(),
            'embedded' => true,
        ])->render();

        /* Assert */
        $this->assertStringContainsString(PaymentResource::getUrl('edit', ['record' => $payment]), $html);
        $this->assertStringContainsString($payment->invoice->invoice_number, $html);
        $this->assertStringNotContainsString('mountTableAction', $html);
    }

    #[Test]
    #[Group('legacy-layout')]
    public function it_returns_to_the_payments_index_after_creating_a_payment_on_the_create_page(): void
    {
        /* Arrange */
        $customer = Relation::factory()->customer()->for($this->company)->create();
        $invoice  = Invoice::factory()->for($this->company)->create([
            'customer_id' => $customer->id,
            'user_id'     => $this->user->id,
        ]);

        /* Act */
        $component = Livewire::actingAs($this->user)
            ->test(CreatePayment::class)
            ->assertSeeHtml('id="btn-submit"')
            ->assertSeeHtml('id="btn-cancel"')
            ->fillForm([
                'invoice_id'     => $invoice->id,
                'payment_method' => PaymentMethod::CASH->value,
                'payment_status' => PaymentStatus::COMPLETED->value,
                'payment_amount' => 75.5,
                'paid_at'        => '2024-11-02',
            ])
            ->call('create');

        /* Assert */
        $component
            ->assertHasNoFormErrors()
            ->assertRedirect(PaymentResource::getUrl('index'));
        $this->assertDatabaseHas('payments', [
            'invoice_id'     => $invoice->id,
            'customer_id'    => $customer->id,
            'payment_method' => PaymentMethod::CASH->value,
            'payment_status' => PaymentStatus::COMPLETED->value,
            'paid_at'        => '2024-11-02 00:00:00',
        ]);
    }

    #[Test]
    #[Group('legacy-layout')]
    public function it_returns_to_the_payments_index_after_saving_a_payment_on_the_edit_page(): void
    {
        /* Arrange */
        $payment = $this->createPayment(['payment_status' => PaymentStatus::PENDING->value]);

        /* Act */
        $component = Livewire::actingAs($this->user)
            ->test(EditPayment::class, ['record' => $payment->id])
            ->assertSeeHtml('id="btn-submit"')
            ->assertFormSet(['invoice_id' => $payment->invoice_id])
            ->fillForm(['payment_status' => PaymentStatus::COMPLETED->value])
            ->call('save');

        /* Assert */
        $component
            ->assertHasNoFormErrors()
            ->assertRedirect(PaymentResource::getUrl('index'));
        $this->assertDatabaseHas('payments', [
            'id'             => $payment->id,
            'payment_status' => PaymentStatus::COMPLETED->value,
        ]);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function createPayment(array $attributes = []): Payment
    {
        $customer = Relation::factory()->customer()->for($this->company)->create();
        $invoice  = Invoice::factory()->for($this->company)->create([
            'customer_id' => $customer->id,
            'user_id'     => $this->user->id,
        ]);

        return Payment::factory()->for($this->company)->create(array_merge([
            'invoice_id'     => $invoice->id,
            'customer_id'    => $customer->id,
            'payment_method' => PaymentMethod::BANK_TRANSFER->value,
            'payment_status' => PaymentStatus::COMPLETED->value,
            'payment_amount' => 250.00,
            'paid_at'        => '2024-11-01',
        ], $attributes));
    }
}
