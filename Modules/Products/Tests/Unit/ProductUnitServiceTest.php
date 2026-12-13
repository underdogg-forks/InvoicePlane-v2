<?php

namespace Modules\Products\Tests\Unit;

use Illuminate\Support\Facades\DB;
use Modules\Core\Tests\AbstractAdminPanelTestCase;
use Modules\Core\Tests\Concerns\AssertsTransactionalFailure;
use Modules\Products\Models\ProductUnit;
use Modules\Products\Services\ProductUnitService;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(ProductUnitService::class)]
class ProductUnitServiceTest extends AbstractAdminPanelTestCase
{
    use AssertsTransactionalFailure;

    private ProductUnitService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(ProductUnitService::class);
    }

    #[Test]
    #[Group('unit')]
    public function it_resolves_the_product_unit_model(): void
    {
        /* Act & Assert */
        $this->assertSame(ProductUnit::class, $this->service->model());
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_a_unit_with_singular_and_plural_names(): void
    {
        /* Act */
        $unit = $this->service->createProductUnit(['unit_name' => 'box', 'unit_name_plrl' => 'boxes']);

        /* Assert */
        $this->assertSame('box', $unit->unit_name);
        $this->assertSame('boxes', $unit->unit_name_plrl);
        $this->assertDatabaseHas('product_units', ['id' => $unit->id, 'unit_name' => 'box', 'unit_name_plrl' => 'boxes']);
    }

    #[Test]
    #[Group('unit')]
    public function it_updates_both_names_of_a_unit(): void
    {
        /* Arrange */
        $unit = ProductUnit::factory()->for($this->company)->create(['unit_name' => 'pc', 'unit_name_plrl' => 'pcs']);

        /* Act */
        $result = $this->service->updateProductUnit($unit, ['unit_name' => 'set', 'unit_name_plrl' => 'sets']);

        /* Assert */
        $this->assertSame($unit, $result);
        $this->assertSame('set', $unit->fresh()->unit_name);
        $this->assertSame('sets', $unit->fresh()->unit_name_plrl);
    }

    #[Test]
    #[Group('unit')]
    public function it_keeps_the_existing_plural_name_when_none_is_given(): void
    {
        /* Arrange */
        $unit = ProductUnit::factory()->for($this->company)->create(['unit_name' => 'pc', 'unit_name_plrl' => 'pcs']);

        /* Act */
        $this->service->updateProductUnit($unit, ['unit_name' => 'piece']);

        /* Assert */
        $this->assertSame('piece', $unit->fresh()->unit_name);
        $this->assertSame('pcs', $unit->fresh()->unit_name_plrl);
    }

    #[Test]
    #[Group('unit')]
    public function it_deletes_a_unit_inside_a_committed_transaction(): void
    {
        /* Arrange */
        $unit  = ProductUnit::factory()->for($this->company)->create();
        $level = DB::transactionLevel();

        /* Act */
        $result = $this->service->deleteProductUnit($unit);

        /* Assert */
        $this->assertSame($unit, $result);
        $this->assertDatabaseMissing('product_units', ['id' => $unit->id]);
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_deleting_fails(): void
    {
        /* Arrange */
        $unit = ProductUnit::factory()->for($this->company)->create();

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            ProductUnit::class,
            'deleting',
            fn () => $this->service->deleteProductUnit($unit)
        );
        $this->assertDatabaseHas('product_units', ['id' => $unit->id]);
    }
}
