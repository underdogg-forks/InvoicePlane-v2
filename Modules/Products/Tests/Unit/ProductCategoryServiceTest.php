<?php

namespace Modules\Products\Tests\Unit;

use Illuminate\Support\Facades\DB;
use Modules\Core\Tests\AbstractAdminPanelTestCase;
use Modules\Core\Tests\Concerns\AssertsTransactionalFailure;
use Modules\Products\Models\ProductCategory;
use Modules\Products\Services\ProductCategoryService;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(ProductCategoryService::class)]
class ProductCategoryServiceTest extends AbstractAdminPanelTestCase
{
    use AssertsTransactionalFailure;

    private ProductCategoryService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(ProductCategoryService::class);
    }

    #[Test]
    #[Group('unit')]
    public function it_resolves_the_product_category_model(): void
    {
        /* Act & Assert */
        $this->assertSame(ProductCategory::class, $this->service->model());
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_a_category(): void
    {
        /* Act */
        $category = $this->service->createProductCategory(['category_name' => 'Hosting']);

        /* Assert */
        $this->assertSame('Hosting', $category->category_name);
        $this->assertDatabaseHas('product_categories', ['id' => $category->id, 'category_name' => 'Hosting']);
    }

    #[Test]
    #[Group('unit')]
    public function it_updates_a_category(): void
    {
        /* Arrange */
        $category = ProductCategory::factory()->for($this->company)->create(['category_name' => 'Old']);

        /* Act */
        $result = $this->service->updateProductCategory($category, ['category_name' => 'New']);

        /* Assert */
        $this->assertSame($category, $result);
        $this->assertSame('New', $category->fresh()->category_name);
    }

    #[Test]
    #[Group('unit')]
    public function it_deletes_a_category_inside_a_committed_transaction(): void
    {
        /* Arrange */
        $category = ProductCategory::factory()->for($this->company)->create();
        $level    = DB::transactionLevel();

        /* Act */
        $result = $this->service->deleteProductCategory($category);

        /* Assert */
        $this->assertSame($category, $result);
        $this->assertDatabaseMissing('product_categories', ['id' => $category->id]);
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_deleting_fails(): void
    {
        /* Arrange */
        $category = ProductCategory::factory()->for($this->company)->create();

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            ProductCategory::class,
            'deleting',
            fn () => $this->service->deleteProductCategory($category)
        );
        $this->assertDatabaseHas('product_categories', ['id' => $category->id]);
    }
}
