<?php

namespace Modules\Expenses\Tests\Unit;

use Illuminate\Support\Facades\DB;
use Modules\Core\Tests\AbstractAdminPanelTestCase;
use Modules\Core\Tests\Concerns\AssertsTransactionalFailure;
use Modules\Expenses\Models\ExpenseCategory;
use Modules\Expenses\Services\ExpenseCategoryService;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use ReflectionProperty;
use RuntimeException;

#[CoversClass(ExpenseCategoryService::class)]
class ExpenseCategoryServiceTest extends AbstractAdminPanelTestCase
{
    use AssertsTransactionalFailure;

    private ExpenseCategoryService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(ExpenseCategoryService::class);
    }

    #[Test]
    #[Group('unit')]
    public function it_resolves_the_expense_category_model(): void
    {
        /* Act & Assert */
        $this->assertSame(ExpenseCategory::class, $this->service->model());
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_a_category_for_the_current_company(): void
    {
        /* Act */
        $category = $this->service->createExpenseCategory(['category_name' => 'Travel']);

        /* Assert */
        $this->assertSame($this->company->id, $category->company_id);
        $this->assertSame('Travel', $category->category_name);
        $this->assertDatabaseHas('expense_categories', ['id' => $category->id, 'category_name' => 'Travel']);
    }

    #[Test]
    #[Group('unit')]
    public function it_refuses_to_create_a_category_without_a_company(): void
    {
        /* Arrange */
        $service = $this->withoutCompany();

        /* Assert */
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Cannot create Expense Category: No current company ID.');

        /* Act */
        $service->createExpenseCategory(['category_name' => 'Travel']);
    }

    #[Test]
    #[Group('unit')]
    public function it_updates_a_category(): void
    {
        /* Arrange */
        $category = ExpenseCategory::factory()->for($this->company)->create(['category_name' => 'Old']);

        /* Act */
        $result = $this->service->updateExpenseCategory($category, ['category_name' => 'New']);

        /* Assert */
        $this->assertSame($category, $result);
        $this->assertSame('New', $category->fresh()->category_name);
        $this->assertSame($this->company->id, $category->fresh()->company_id);
    }

    #[Test]
    #[Group('unit')]
    public function it_refuses_to_update_a_category_without_a_company(): void
    {
        /* Arrange */
        $category = ExpenseCategory::factory()->for($this->company)->create(['category_name' => 'Old']);
        $service  = $this->withoutCompany();

        /* Assert */
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Cannot update Expense Category: No current company ID.');

        /* Act */
        $service->updateExpenseCategory($category, ['category_name' => 'New']);
    }

    #[Test]
    #[Group('unit')]
    public function it_deletes_a_category_inside_a_committed_transaction(): void
    {
        /* Arrange */
        $category = ExpenseCategory::factory()->for($this->company)->create();
        $level    = DB::transactionLevel();

        /* Act */
        $result = $this->service->deleteExpenseCategory($category);

        /* Assert */
        $this->assertSame($category, $result);
        $this->assertDatabaseMissing('expense_categories', ['id' => $category->id]);
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_deleting_fails(): void
    {
        /* Arrange */
        $category = ExpenseCategory::factory()->for($this->company)->create();

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            ExpenseCategory::class,
            'deleting',
            fn () => $this->service->deleteExpenseCategory($category)
        );
        $this->assertDatabaseHas('expense_categories', ['id' => $category->id]);
    }

    private function withoutCompany(): ExpenseCategoryService
    {
        $service  = app(ExpenseCategoryService::class);
        $property = new ReflectionProperty($service, 'companyId');
        $property->setValue($service, null);

        return $service;
    }
}
