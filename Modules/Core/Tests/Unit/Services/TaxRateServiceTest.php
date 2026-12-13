<?php

namespace Modules\Core\Tests\Unit\Services;

use Illuminate\Support\Facades\DB;
use Modules\Core\Enums\TaxRateType;
use Modules\Core\Models\TaxRate;
use Modules\Core\Services\TaxRateService;
use Modules\Core\Tests\AbstractAdminPanelTestCase;
use Modules\Core\Tests\Concerns\AssertsTransactionalFailure;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(TaxRateService::class)]
class TaxRateServiceTest extends AbstractAdminPanelTestCase
{
    use AssertsTransactionalFailure;

    private TaxRateService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(TaxRateService::class);
    }

    #[Test]
    #[Group('unit')]
    public function it_resolves_the_tax_rate_model(): void
    {
        /* Act & Assert */
        $this->assertSame(TaxRate::class, $this->service->model());
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_a_tax_rate_for_the_current_company(): void
    {
        /* Act */
        $taxRate = $this->service->createTaxRate([
            'tax_rate_type' => TaxRateType::INCLUSIVE->value,
            'is_active'     => true,
            'code'          => 'MUT-' . $this->company->id . '-A',
            'name'          => 'VAT 21',
            'rate'          => 21,
        ]);

        /* Assert */
        $this->assertSame($this->company->id, $taxRate->company_id);
        $this->assertSame(TaxRateType::INCLUSIVE, $taxRate->tax_rate_type);
        $this->assertTrue($taxRate->is_active);
        $this->assertSame('MUT-' . $this->company->id . '-A', $taxRate->code);
        $this->assertSame('VAT 21', $taxRate->name);
        $this->assertEquals(21, $taxRate->rate);
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_an_inactive_tax_rate_when_optional_fields_are_omitted(): void
    {
        /* Act */
        $taxRate = $this->service->createTaxRate([
            'tax_rate_type' => TaxRateType::EXCLUSIVE->value,
            'code'          => 'MUT-ZERO',
            'name'          => 'Zero',
            'rate'          => 0,
        ]);

        /* Assert */
        $this->assertFalse($taxRate->fresh()->is_active);
    }

    #[Test]
    #[Group('unit')]
    public function it_updates_a_tax_rate_and_returns_the_same_instance(): void
    {
        /* Arrange */
        $taxRate = TaxRate::factory()->for($this->company)->create([
            'tax_rate_type' => TaxRateType::EXCLUSIVE->value,
            'is_active'     => true,
            'code'          => 'OLD',
            'name'          => 'Old',
            'rate'          => 5,
        ]);

        /* Act */
        $result = $this->service->updateTaxRate($taxRate, [
            'tax_rate_type' => TaxRateType::INCLUSIVE->value,
            'is_active'     => false,
            'code'          => 'NEW',
            'name'          => 'New',
            'rate'          => 9,
        ]);

        /* Assert */
        $this->assertSame($taxRate, $result);
        $fresh = $taxRate->fresh();
        $this->assertSame($this->company->id, $fresh->company_id);
        $this->assertSame(TaxRateType::INCLUSIVE, $fresh->tax_rate_type);
        $this->assertFalse($fresh->is_active);
        $this->assertSame('NEW', $fresh->code);
        $this->assertSame('New', $fresh->name);
        $this->assertEquals(9, $fresh->rate);
    }

    #[Test]
    #[Group('unit')]
    public function it_deletes_a_tax_rate_inside_a_committed_transaction(): void
    {
        /* Arrange */
        $taxRate = TaxRate::factory()->for($this->company)->create();
        $level   = DB::transactionLevel();

        /* Act */
        $result = $this->service->deleteTaxRate($taxRate);

        /* Assert */
        $this->assertSame($taxRate, $result);
        $this->assertDatabaseMissing('tax_rates', ['id' => $taxRate->id]);
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_deleting_fails(): void
    {
        /* Arrange */
        $taxRate = TaxRate::factory()->for($this->company)->create();

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            TaxRate::class,
            'deleting',
            fn () => $this->service->deleteTaxRate($taxRate)
        );
        $this->assertDatabaseHas('tax_rates', ['id' => $taxRate->id]);
    }
}
