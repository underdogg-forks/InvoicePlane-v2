<?php

namespace Modules\Expenses\Tests\Unit;

use Illuminate\Support\Facades\DB;
use Modules\Clients\Models\Relation;
use Modules\Core\Tests\AbstractAdminPanelTestCase;
use Modules\Core\Tests\Concerns\AssertsTransactionalFailure;
use Modules\Expenses\Enums\ExpenseStatus;
use Modules\Expenses\Enums\ExpenseType;
use Modules\Expenses\Models\Expense;
use Modules\Expenses\Models\ExpenseCategory;
use Modules\Expenses\Models\ExpenseItem;
use Modules\Expenses\Services\ExpenseService;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(ExpenseService::class)]
class ExpenseServiceTest extends AbstractAdminPanelTestCase
{
    use AssertsTransactionalFailure;

    private ExpenseService $service;

    private Relation $customer;

    private Relation $vendor;

    private ExpenseCategory $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service  = app(ExpenseService::class);
        $this->customer = Relation::factory()->for($this->company)->customer()->create();
        $this->vendor   = Relation::factory()->for($this->company)->customer()->create();
        $this->category = ExpenseCategory::factory()->for($this->company)->create();
    }

    #[Test]
    #[Group('unit')]
    public function it_resolves_the_expense_model(): void
    {
        /* Act & Assert */
        $this->assertSame(Expense::class, $this->service->model());
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_an_expense_with_every_field(): void
    {
        /* Arrange */
        $level = DB::transactionLevel();

        /* Act */
        $expense = $this->service->createExpense($this->payload())->fresh();

        /* Assert */
        $this->assertSame($this->customer->id, $expense->customer_id);
        $this->assertSame($this->vendor->id, $expense->vendor_id);
        $this->assertSame($this->category->id, $expense->category_id);
        $this->assertSame('EXP-TEST-1', $expense->expense_number);
        $this->assertSame(ExpenseStatus::APPROVED, $expense->expense_status);
        $this->assertSame(ExpenseType::TRAVEL, $expense->expense_type);
        $this->assertSame('2026-03-15', $expense->expensed_at->toDateString());
        $this->assertEquals(250.75, $expense->expense_amount);
        $this->assertSame('Train tickets', $expense->description);
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_defaults_a_new_expense_to_one_time_expensed_now(): void
    {
        /* Act */
        $expense = $this->service->createExpense([
            'customer_id'    => $this->customer->id,
            'category_id'    => $this->category->id,
            'expense_number' => 'EXP-DEFAULTS',
            'expense_status' => ExpenseStatus::DRAFT->value,
            'expense_amount' => 1,
        ])->fresh();

        /* Assert */
        $this->assertSame(ExpenseType::ONE_TIME, $expense->expense_type);
        $this->assertSame('2026-01-01', $expense->expensed_at->toDateString());
        $this->assertNull($expense->vendor_id);
        $this->assertNull($expense->description);
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_expense_items_with_every_field(): void
    {
        /* Act */
        $expense = $this->service->createExpense($this->payload([
            'expenseItems' => [[
                'is_recurring' => true,
                'quantity'     => 2,
                'price'        => 30,
                'discount'     => 5,
                'subtotal'     => 55,
                'tax_1'        => 1.5,
                'tax_2'        => 2.5,
            ]],
        ]));

        /* Assert */
        $this->assertCount(1, $expense->expenseItems);
        $item = $expense->expenseItems->first()->fresh();
        $this->assertNull($item->item_id);
        $this->assertTrue((bool) $item->is_recurring);
        $this->assertEquals(2, $item->quantity);
        $this->assertEquals(30, $item->price);
        $this->assertEquals(5, $item->discount);
        $this->assertEquals(55, $item->subtotal);
        $this->assertEquals(1.5, $item->tax_1);
        $this->assertEquals(2.5, $item->tax_2);
    }

    #[Test]
    #[Group('unit')]
    public function it_defaults_expense_item_optionals_and_computes_the_subtotal(): void
    {
        /* Act */
        $expense = $this->service->createExpense($this->payload([
            'expenseItems' => [['quantity' => 3, 'price' => 7]],
        ]));

        /* Assert */
        $item = $expense->expenseItems->first()->fresh();
        $this->assertFalse((bool) $item->is_recurring);
        $this->assertEquals(0, $item->discount);
        $this->assertEquals(21, $item->subtotal);
        $this->assertEquals(0, $item->tax_1);
        $this->assertEquals(0, $item->tax_2);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_creating_fails(): void
    {
        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Expense::class,
            'creating',
            fn () => $this->service->createExpense($this->payload(['expense_number' => 'EXP-BOOM']))
        );
        $this->assertDatabaseMissing('expenses', ['expense_number' => 'EXP-BOOM']);
    }

    #[Test]
    #[Group('unit')]
    public function it_updates_every_expense_field(): void
    {
        /* Arrange */
        $expense = $this->makeExpense();
        $level   = DB::transactionLevel();

        /* Act */
        $result = $this->service->updateExpense($expense, $this->payload([
            'expense_number' => 'EXP-NEW',
            'expense_status' => ExpenseStatus::PAID->value,
            'expense_type'   => ExpenseType::UTILITY->value,
            'expensed_at'    => '2026-04-04',
            'expense_amount' => 99.5,
            'description'    => 'New description',
        ]));

        /* Assert */
        $this->assertSame($expense, $result);
        $fresh = $expense->fresh();
        $this->assertSame('EXP-NEW', $fresh->expense_number);
        $this->assertSame(ExpenseStatus::PAID, $fresh->expense_status);
        $this->assertSame(ExpenseType::UTILITY, $fresh->expense_type);
        $this->assertSame('2026-04-04', $fresh->expensed_at->toDateString());
        $this->assertEquals(99.5, $fresh->expense_amount);
        $this->assertSame('New description', $fresh->description);
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_does_not_overwrite_columns_with_null_on_update(): void
    {
        /* Arrange */
        $expense = $this->makeExpense();

        /* Act */
        $this->service->updateExpense($expense, $this->payload([
            'vendor_id'      => null,
            'expense_number' => null,
            'expense_status' => null,
            'expense_type'   => null,
            'expense_amount' => null,
            'description'    => null,
        ]));

        /* Assert */
        $fresh = $expense->fresh();
        $this->assertSame($this->vendor->id, $fresh->vendor_id);
        $this->assertSame('EXP-OLD', $fresh->expense_number);
        $this->assertSame(ExpenseStatus::DRAFT, $fresh->expense_status);
        $this->assertSame(ExpenseType::FIXED, $fresh->expense_type);
        $this->assertEquals(10, $fresh->expense_amount);
        $this->assertSame('Old description', $fresh->description);
    }

    #[Test]
    #[Group('unit')]
    public function it_adds_updates_and_deletes_expense_items_on_update(): void
    {
        /* Arrange */
        $expense = $this->makeExpense();
        $keep    = ExpenseItem::create(['expense_id' => $expense->id, 'quantity' => 1, 'price' => 10, 'subtotal' => 10]);
        $remove  = ExpenseItem::create(['expense_id' => $expense->id, 'quantity' => 1, 'price' => 20, 'subtotal' => 20]);
        $stay    = ExpenseItem::create(['expense_id' => $expense->id, 'quantity' => 1, 'price' => 30, 'subtotal' => 30]);

        /* Act */
        $this->service->updateExpense($expense, $this->payload([
            'expenseItems' => [
                ['id' => $keep->id, 'quantity' => 4, 'price' => 5, 'discount' => 1, 'tax_1' => 2, 'tax_2' => 3, 'is_recurring' => true],
                ['id'       => $remove->id, '_delete' => true],
                ['quantity' => 6, 'price' => 2],
            ],
        ]));

        /* Assert */
        $items = $expense->expenseItems()->get();
        $this->assertCount(3, $items);
        $this->assertNull($items->firstWhere('id', $remove->id));
        $this->assertNotNull($items->firstWhere('id', $stay->id));
        $updated = $items->firstWhere('id', $keep->id);
        $this->assertEquals(4, $updated->quantity);
        $this->assertEquals(5, $updated->price);
        $this->assertEquals(1, $updated->discount);
        $this->assertEquals(20, $updated->subtotal);
        $this->assertEquals(2, $updated->tax_1);
        $this->assertEquals(3, $updated->tax_2);
        $this->assertTrue((bool) $updated->is_recurring);
        $added = $items->first(fn ($i) => $i->id !== $keep->id && $i->id !== $stay->id);
        $this->assertEquals(6, $added->quantity);
        $this->assertEquals(12, $added->subtotal);
        $this->assertEquals(0, $added->discount);
        $this->assertFalse((bool) $added->is_recurring);
    }

    #[Test]
    #[Group('unit')]
    public function it_ignores_a_delete_flag_for_an_item_that_does_not_belong_to_the_expense(): void
    {
        /* Arrange */
        $expense = $this->makeExpense();
        $other   = $this->makeExpense();
        $foreign = ExpenseItem::create(['expense_id' => $other->id, 'quantity' => 1, 'price' => 10, 'subtotal' => 10]);

        /* Act */
        $this->service->updateExpense($expense, $this->payload([
            'expenseItems' => [['id' => $foreign->id, '_delete' => true]],
        ]));

        /* Assert */
        $this->assertNotNull(ExpenseItem::find($foreign->id));
        $this->assertSame(0, $expense->expenseItems()->count());
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_updating_fails(): void
    {
        /* Arrange */
        $expense = $this->makeExpense();

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Expense::class,
            'updating',
            fn () => $this->service->updateExpense($expense, $this->payload(['description' => 'Changed']))
        );
        $this->assertSame('Old description', $expense->fresh()->description);
    }

    #[Test]
    #[Group('unit')]
    public function it_deletes_an_expense_and_its_items_inside_a_committed_transaction(): void
    {
        /* Arrange */
        $expense = $this->makeExpense();
        $item    = ExpenseItem::create(['expense_id' => $expense->id, 'quantity' => 1, 'price' => 10, 'subtotal' => 10]);
        $level   = DB::transactionLevel();

        /* Act */
        $result = $this->service->deleteExpense($expense);

        /* Assert */
        $this->assertSame($expense, $result);
        $this->assertNull(Expense::withoutGlobalScopes()->find($expense->id));
        $this->assertNull(ExpenseItem::find($item->id));
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_deleting_fails(): void
    {
        /* Arrange */
        $expense = $this->makeExpense();
        $item    = ExpenseItem::create(['expense_id' => $expense->id, 'quantity' => 1, 'price' => 10, 'subtotal' => 10]);

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Expense::class,
            'deleting',
            fn () => $this->service->deleteExpense($expense)
        );
        $this->assertNotNull(Expense::withoutGlobalScopes()->find($expense->id));
        $this->assertNotNull(ExpenseItem::find($item->id));
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'customer_id'    => $this->customer->id,
            'vendor_id'      => $this->vendor->id,
            'category_id'    => $this->category->id,
            'expense_number' => 'EXP-TEST-1',
            'expense_status' => ExpenseStatus::APPROVED->value,
            'expense_type'   => ExpenseType::TRAVEL->value,
            'expensed_at'    => '2026-03-15',
            'expense_amount' => 250.75,
            'description'    => 'Train tickets',
        ], $override);
    }

    private function makeExpense(): Expense
    {
        return Expense::factory()->for($this->company)->create([
            'customer_id'    => $this->customer->id,
            'vendor_id'      => $this->vendor->id,
            'category_id'    => $this->category->id,
            'expense_number' => 'EXP-OLD',
            'expense_status' => ExpenseStatus::DRAFT->value,
            'expense_type'   => ExpenseType::FIXED->value,
            'expensed_at'    => '2025-01-01',
            'expense_amount' => 10,
            'description'    => 'Old description',
        ]);
    }
}
