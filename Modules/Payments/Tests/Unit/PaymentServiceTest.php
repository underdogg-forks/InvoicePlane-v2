<?php

namespace Modules\Payments\Tests\Unit;

use Illuminate\Support\Facades\DB;
use Modules\Clients\Models\Relation;
use Modules\Core\Tests\AbstractAdminPanelTestCase;
use Modules\Core\Tests\Concerns\AssertsTransactionalFailure;
use Modules\Invoices\Enums\InvoiceStatus;
use Modules\Invoices\Models\Invoice;
use Modules\Payments\Enums\PaymentMethod;
use Modules\Payments\Enums\PaymentStatus;
use Modules\Payments\Models\Payment;
use Modules\Payments\Services\PaymentService;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(PaymentService::class)]
class PaymentServiceTest extends AbstractAdminPanelTestCase
{
    use AssertsTransactionalFailure;

    private PaymentService $service;

    private Relation $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service  = app(PaymentService::class);
        $this->customer = Relation::factory()->for($this->company)->customer()->create();
    }

    #[Test]
    #[Group('unit')]
    public function it_resolves_the_payment_model(): void
    {
        /* Act & Assert */
        $this->assertSame(Payment::class, $this->service->model());
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_a_payment_with_every_field(): void
    {
        /* Arrange */
        $invoice = $this->invoice(500);

        /* Act */
        $payment = $this->service->createPayment([
            'customer_id'    => $this->customer->id,
            'invoice_id'     => $invoice->id,
            'payment_method' => PaymentMethod::BANK_TRANSFER->value,
            'payment_status' => PaymentStatus::COMPLETED->value,
            'payment_amount' => 123.4500,
            'paid_at'        => '2026-01-01',
            'note'           => 'Wire ref 42',
            'payment_number' => 'PAY-TEST-1',
        ])->fresh();

        /* Assert */
        $this->assertSame($this->customer->id, $payment->customer_id);
        $this->assertSame($invoice->id, $payment->invoice_id);
        $this->assertSame(PaymentStatus::COMPLETED, $payment->payment_status);
        $this->assertEquals(123.45, $payment->payment_amount);
        $this->assertSame('Wire ref 42', $payment->notes);
        $this->assertSame('PAY-TEST-1', $payment->payment_number);
    }

    #[Test]
    #[Group('unit')]
    public function it_takes_the_customer_from_the_invoice_and_defaults_to_pending(): void
    {
        /* Arrange */
        $invoice = $this->invoice(500);

        /* Act */
        $payment = $this->service->createPayment([
            'invoice_id'     => $invoice->id,
            'payment_method' => PaymentMethod::BANK_TRANSFER->value,
            'payment_amount' => 10,
            'paid_at'        => '2026-01-01',
        ])->fresh();

        /* Assert */
        $this->assertSame($this->customer->id, $payment->customer_id);
        $this->assertSame(PaymentStatus::PENDING, $payment->payment_status);
        $this->assertNull($payment->notes);
        $this->assertNull($payment->merchant_client_id);
        $this->assertNull($payment->payment_number);
    }

    #[Test]
    #[Group('unit')]
    public function it_updates_a_payment_inside_a_committed_transaction(): void
    {
        /* Arrange */
        $invoice = $this->invoice(500);
        $payment = $this->pay($invoice, 100);
        $level   = DB::transactionLevel();

        /* Act */
        $result = $this->service->updatePayment($payment, [
            'customer_id'    => $this->customer->id,
            'invoice_id'     => $invoice->id,
            'payment_method' => PaymentMethod::BANK_TRANSFER->value,
            'payment_status' => PaymentStatus::REFUNDED->value,
            'payment_amount' => 55.5,
            'paid_at'        => '2026-02-02',
            'note'           => 'Corrected',
        ]);

        /* Assert */
        $this->assertSame($payment, $result);
        $fresh = $payment->fresh();
        $this->assertSame(PaymentStatus::REFUNDED, $fresh->payment_status);
        $this->assertEquals(55.5, $fresh->payment_amount);
        $this->assertSame('Corrected', $fresh->notes);
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_updating_fails(): void
    {
        /* Arrange */
        $invoice = $this->invoice(500);
        $payment = $this->pay($invoice, 100);

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Payment::class,
            'updating',
            fn () => $this->service->updatePayment($payment, [
                'customer_id'    => $this->customer->id,
                'invoice_id'     => $invoice->id,
                'payment_method' => PaymentMethod::BANK_TRANSFER->value,
                'payment_amount' => 1,
                'paid_at'        => '2026-02-02',
            ])
        );
        $this->assertEquals(100, $payment->fresh()->payment_amount);
    }

    #[Test]
    #[Group('unit')]
    public function it_deletes_a_payment_inside_a_committed_transaction(): void
    {
        /* Arrange */
        $payment = $this->pay($this->invoice(500), 100);
        $level   = DB::transactionLevel();

        /* Act */
        $result = $this->service->deletePayment($payment);

        /* Assert */
        $this->assertSame($payment, $result);
        $this->assertNull(Payment::withoutGlobalScopes()->find($payment->id));
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_deleting_fails(): void
    {
        /* Arrange */
        $payment = $this->pay($this->invoice(500), 100);

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Payment::class,
            'deleting',
            fn () => $this->service->deletePayment($payment)
        );
        $this->assertNotNull(Payment::withoutGlobalScopes()->find($payment->id));
    }

    #[Test]
    #[Group('unit')]
    public function it_records_an_invoice_payment_against_the_invoices_customer(): void
    {
        /* Arrange */
        $invoice = $this->invoice(500);

        /* Act */
        $payment = $this->pay($invoice, 100, ['note' => 'First instalment'])->fresh();

        /* Assert */
        $this->assertSame($invoice->id, $payment->invoice_id);
        $this->assertSame($invoice->customer_id, $payment->customer_id);
        $this->assertSame(PaymentStatus::COMPLETED, $payment->payment_status);
        $this->assertSame('First instalment', $payment->notes);
    }

    #[Test]
    #[Group('unit')]
    public function it_honours_an_explicit_status_and_leaves_notes_empty_by_default(): void
    {
        /* Arrange */
        $invoice = $this->invoice(500);

        /* Act */
        $payment = $this->pay($invoice, 100, ['payment_status' => PaymentStatus::PENDING->value])->fresh();

        /* Assert */
        $this->assertSame(PaymentStatus::PENDING, $payment->payment_status);
        $this->assertNull($payment->notes);
    }

    #[Test]
    #[Group('unit')]
    public function it_marks_a_sent_invoice_partially_paid_after_a_partial_payment(): void
    {
        /* Arrange */
        $invoice = $this->invoice(100, InvoiceStatus::SENT);

        /* Act */
        $this->pay($invoice, 40);

        /* Assert */
        $this->assertSame(InvoiceStatus::PARTIALLY_PAID, $invoice->fresh()->invoice_status);
    }

    #[Test]
    #[Group('unit')]
    public function it_marks_a_viewed_invoice_partially_paid_after_a_partial_payment(): void
    {
        /* Arrange */
        $invoice = $this->invoice(100, InvoiceStatus::VIEWED);

        /* Act */
        $this->pay($invoice, 40);

        /* Assert */
        $this->assertSame(InvoiceStatus::PARTIALLY_PAID, $invoice->fresh()->invoice_status);
    }

    #[Test]
    #[Group('unit')]
    public function it_marks_an_invoice_paid_once_the_exact_total_is_settled(): void
    {
        /* Arrange */
        $invoice = $this->invoice(100, InvoiceStatus::SENT);

        /* Act */
        $this->pay($invoice, 100);

        /* Assert */
        $this->assertSame(InvoiceStatus::PAID, $invoice->fresh()->invoice_status);
    }

    #[Test]
    #[Group('unit')]
    public function it_marks_an_invoice_paid_when_it_is_overpaid(): void
    {
        /* Arrange */
        $invoice = $this->invoice(100, InvoiceStatus::SENT);

        /* Act */
        $this->pay($invoice, 150);

        /* Assert */
        $this->assertSame(InvoiceStatus::PAID, $invoice->fresh()->invoice_status);
    }

    #[Test]
    #[Group('unit')]
    public function it_keeps_an_overdue_invoice_overdue_after_a_partial_payment(): void
    {
        /* Arrange */
        $invoice = $this->invoice(100, InvoiceStatus::OVERDUE);

        /* Act */
        $this->pay($invoice, 40);

        /* Assert */
        $this->assertSame(InvoiceStatus::OVERDUE, $invoice->fresh()->invoice_status);
    }

    #[Test]
    #[Group('unit')]
    public function it_keeps_a_draft_invoice_draft_after_a_partial_payment(): void
    {
        /* Arrange */
        $invoice = $this->invoice(100, InvoiceStatus::DRAFT);

        /* Act */
        $this->pay($invoice, 40);

        /* Assert */
        $this->assertSame(InvoiceStatus::DRAFT, $invoice->fresh()->invoice_status);
    }

    #[Test]
    #[Group('unit')]
    public function it_settles_an_overdue_invoice_when_paid_in_full(): void
    {
        /* Arrange */
        $invoice = $this->invoice(100, InvoiceStatus::OVERDUE);

        /* Act */
        $this->pay($invoice, 100);

        /* Assert */
        $this->assertSame(InvoiceStatus::PAID, $invoice->fresh()->invoice_status);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_the_payment_when_syncing_the_invoice_fails(): void
    {
        /* Arrange */
        $invoice = $this->invoice(100, InvoiceStatus::SENT);

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Invoice::class,
            'updating',
            fn () => $this->pay($invoice, 40)
        );
        $this->assertSame(0, Payment::withoutGlobalScopes()->where('invoice_id', $invoice->id)->count());
    }

    #[Test]
    #[Group('unit')]
    public function it_computes_the_open_balance_as_total_minus_payments(): void
    {
        /* Arrange */
        $invoice = $this->invoice(100);
        $this->pay($invoice, 30);
        $this->pay($invoice, 12.5);

        /* Act & Assert */
        $this->assertSame(57.5, $this->service->amountOwed($invoice));
    }

    #[Test]
    #[Group('unit')]
    public function it_keeps_four_decimals_in_the_open_balance(): void
    {
        /* Arrange */
        $invoice = $this->invoice(0.7);
        $this->pay($invoice, 0.1);

        /* Act & Assert */
        $this->assertSame(0.6, $this->service->amountOwed($invoice));
    }

    #[Test]
    #[Group('unit')]
    public function it_does_not_round_the_balance_below_four_decimals(): void
    {
        /* Arrange */
        $invoice = $this->invoice(100);
        $this->pay($invoice, 99.8766);

        /* Act & Assert */
        $this->assertSame(0.1234, $this->service->amountOwed($invoice));
    }

    #[Test]
    #[Group('unit')]
    public function it_never_reports_a_negative_open_balance(): void
    {
        /* Arrange */
        $invoice = $this->invoice(100);
        $this->pay($invoice, 150);

        /* Act & Assert */
        $this->assertSame(0.0, $this->service->amountOwed($invoice));
    }

    private function invoice(float $total, InvoiceStatus $status = InvoiceStatus::SENT): Invoice
    {
        return Invoice::factory()->for($this->company)->create([
            'customer_id'    => $this->customer->id,
            'invoice_total'  => $total,
            'invoice_status' => $status->value,
        ]);
    }

    private function pay(Invoice $invoice, float $amount, array $extra = []): Payment
    {
        return $this->service->enterInvoicePayment($invoice, array_merge([
            'payment_method' => PaymentMethod::BANK_TRANSFER->value,
            'payment_amount' => $amount,
            'paid_at'        => '2026-01-01',
        ], $extra));
    }
}
