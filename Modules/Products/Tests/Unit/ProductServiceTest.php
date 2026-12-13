<?php

namespace Modules\Products\Tests\Unit;

use Illuminate\Support\Facades\DB;
use Modules\Core\Models\TaxRate;
use Modules\Core\Tests\AbstractAdminPanelTestCase;
use Modules\Core\Tests\Concerns\AssertsTransactionalFailure;
use Modules\Products\Enums\ProductType;
use Modules\Products\Models\Product;
use Modules\Products\Models\ProductCategory;
use Modules\Products\Models\ProductUnit;
use Modules\Products\Services\ProductService;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(ProductService::class)]
class ProductServiceTest extends AbstractAdminPanelTestCase
{
    use AssertsTransactionalFailure;

    private ProductService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(ProductService::class);
    }

    #[Test]
    #[Group('unit')]
    public function it_resolves_the_product_model(): void
    {
        /* Act & Assert */
        $this->assertSame(Product::class, $this->service->model());
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_a_product_with_every_field_for_the_current_company(): void
    {
        /* Arrange */
        $data = $this->fullPayload();

        /* Act */
        $product = $this->service->createProduct($data)->fresh();

        /* Assert */
        $this->assertSame($this->company->id, $product->company_id);
        $this->assertSame($data['category_id'], $product->category_id);
        $this->assertSame($data['unit_id'], $product->unit_id);
        $this->assertSame(ProductType::SERVICE, $product->type);
        $this->assertSame('SKU-1', $product->code);
        $this->assertSame('Consulting', $product->product_name);
        $this->assertEquals(150.5, $product->price);
        $this->assertEquals(80.25, $product->cost_price);
        $this->assertEquals(42, $product->product_tariff);
        $this->assertSame($data['tax_rate_id'], $product->tax_rate_id);
        $this->assertSame($data['tax_rate_2_id'], $product->tax_rate_2_id);
        $this->assertSame('Hourly consulting', $product->description);
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_a_product_with_only_the_required_fields(): void
    {
        /* Arrange */
        $category = ProductCategory::factory()->for($this->company)->create();

        /* Act */
        $product = $this->service->createProduct([
            'category_id'  => $category->id,
            'type'         => ProductType::PRODUCT->value,
            'code'         => 'MIN-1',
            'product_name' => 'Minimal',
            'price'        => 10,
        ])->fresh();

        /* Assert */
        $this->assertNull($product->unit_id);
        $this->assertNull($product->cost_price);
        $this->assertNull($product->product_tariff);
        $this->assertNull($product->tax_rate_id);
        $this->assertNull($product->tax_rate_2_id);
        $this->assertNull($product->description);
    }

    #[Test]
    #[Group('unit')]
    public function it_updates_every_field_of_a_product(): void
    {
        /* Arrange */
        $product = Product::factory()->for($this->company)->create();
        $data    = $this->fullPayload();

        /* Act */
        $result = $this->service->updateProduct($product, $data);

        /* Assert */
        $this->assertSame($product, $result);
        $fresh = $product->fresh();
        $this->assertSame($this->company->id, $fresh->company_id);
        $this->assertSame($data['category_id'], $fresh->category_id);
        $this->assertSame($data['unit_id'], $fresh->unit_id);
        $this->assertSame(ProductType::SERVICE, $fresh->type);
        $this->assertSame('SKU-1', $fresh->code);
        $this->assertSame('Consulting', $fresh->product_name);
        $this->assertEquals(150.5, $fresh->price);
        $this->assertEquals(80.25, $fresh->cost_price);
        $this->assertEquals(42, $fresh->product_tariff);
        $this->assertSame($data['tax_rate_id'], $fresh->tax_rate_id);
        $this->assertSame($data['tax_rate_2_id'], $fresh->tax_rate_2_id);
        $this->assertSame('Hourly consulting', $fresh->description);
    }

    #[Test]
    #[Group('unit')]
    public function it_clears_optional_fields_that_are_omitted_on_update(): void
    {
        /* Arrange */
        $data    = $this->fullPayload();
        $product = $this->service->createProduct($data);

        /* Act */
        $this->service->updateProduct($product, [
            'category_id'  => $data['category_id'],
            'type'         => ProductType::SERVICE->value,
            'code'         => 'SKU-1',
            'product_name' => 'Consulting',
            'price'        => 150.5,
        ]);

        /* Assert */
        $fresh = $product->fresh();
        $this->assertNull($fresh->unit_id);
        $this->assertNull($fresh->cost_price);
        $this->assertNull($fresh->product_tariff);
        $this->assertNull($fresh->tax_rate_id);
        $this->assertNull($fresh->tax_rate_2_id);
        $this->assertNull($fresh->description);
    }

    #[Test]
    #[Group('unit')]
    public function it_deletes_a_product_inside_a_committed_transaction(): void
    {
        /* Arrange */
        $product = Product::factory()->for($this->company)->create();
        $level   = DB::transactionLevel();

        /* Act */
        $result = $this->service->deleteProduct($product);

        /* Assert */
        $this->assertSame($product, $result);
        $this->assertTransactionLevelUnchanged($level);
        $this->assertNull(Product::withoutGlobalScopes()->find($product->id));
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_deleting_fails(): void
    {
        /* Arrange */
        $product = Product::factory()->for($this->company)->create();

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Product::class,
            'deleting',
            fn () => $this->service->deleteProduct($product)
        );
        $this->assertNotNull(Product::withoutGlobalScopes()->find($product->id));
    }

    private function fullPayload(): array
    {
        $category = ProductCategory::factory()->for($this->company)->create();
        $unit     = ProductUnit::factory()->for($this->company)->create();
        $taxRate  = TaxRate::factory()->for($this->company)->create();
        $taxRate2 = TaxRate::factory()->for($this->company)->create();

        return [
            'category_id'    => $category->id,
            'unit_id'        => $unit->id,
            'type'           => ProductType::SERVICE->value,
            'code'           => 'SKU-1',
            'product_name'   => 'Consulting',
            'price'          => 150.5,
            'cost_price'     => 80.25,
            'product_tariff' => 42,
            'tax_rate_id'    => $taxRate->id,
            'tax_rate_2_id'  => $taxRate2->id,
            'description'    => 'Hourly consulting',
        ];
    }
}
