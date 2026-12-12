<?php

namespace Modules\Products\Tests\Feature;

use Livewire\Livewire;
use Modules\Core\Tests\AbstractCompanyPanelTestCase;
use Modules\Products\Enums\ProductType;
use Modules\Products\Filament\Company\Resources\ProductCategories\Pages\EditProductCategory;
use Modules\Products\Filament\Company\Resources\ProductCategories\Pages\ListProductCategories;
use Modules\Products\Filament\Company\Resources\ProductCategories\ProductCategoryResource;
use Modules\Products\Filament\Company\Resources\Products\Pages\CreateProduct;
use Modules\Products\Filament\Company\Resources\Products\Pages\EditProduct;
use Modules\Products\Filament\Company\Resources\Products\Pages\ListProducts;
use Modules\Products\Filament\Company\Resources\Products\ProductResource;
use Modules\Products\Filament\Company\Resources\ProductUnits\Pages\CreateProductUnit;
use Modules\Products\Filament\Company\Resources\ProductUnits\Pages\ListProductUnits;
use Modules\Products\Filament\Company\Resources\ProductUnits\ProductUnitResource;
use Modules\Products\Models\Product;
use Modules\Products\Models\ProductCategory;
use Modules\Products\Models\ProductUnit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

/**
 * The product, family (product category) and unit screens are ports of the
 * InvoicePlane v1.7.3 views (products/*, families/*, units/*).
 */
#[CoversClass(ListProducts::class)]
#[CoversClass(CreateProduct::class)]
#[CoversClass(EditProduct::class)]
#[CoversClass(ListProductCategories::class)]
#[CoversClass(ListProductUnits::class)]
class ProductsLegacyLayoutTest extends AbstractCompanyPanelTestCase
{
    #[Test]
    #[Group('legacy-layout')]
    public function it_renders_the_legacy_products_table_with_a_link_to_the_create_page(): void
    {
        /* Arrange */
        $product = $this->createProduct(['product_name' => 'Legacy Widget', 'code' => 'LEG-001']);

        /* Act */
        $component = Livewire::actingAs($this->user)->test(ListProducts::class);

        /* Assert */
        $component
            ->assertSuccessful()
            ->assertActionDoesNotExist('create')
            ->assertSeeHtml('id="headerbar"')
            ->assertSeeHtml('id="filter_results"')
            ->assertSeeHtml('href="' . ProductResource::getUrl('create') . '"')
            ->assertSeeHtml('href="' . ProductResource::getUrl('edit', ['record' => $product]) . '"')
            ->assertSeeHtml('href="' . ProductCategoryResource::getUrl('edit', ['record' => $product->category_id]) . '"')
            ->assertSee('Legacy Widget')
            ->assertSee('LEG-001')
            ->assertSee($product->productCategory->category_name)
            ->assertSeeHtml("mountTableAction('delete', '{$product->id}')");
    }

    #[Test]
    #[Group('legacy-layout')]
    public function it_stores_the_purchase_price_and_returns_to_the_products_index_after_creating_a_product(): void
    {
        /* Arrange */
        $category = ProductCategory::factory()->for($this->company)->create();

        /* Act */
        $component = Livewire::actingAs($this->user)
            ->test(CreateProduct::class)
            ->assertSeeHtml('id="btn-submit"')
            ->assertSee(trans('ip.new_product'))
            ->assertSee(trans('ip.extra_information'))
            ->fillForm([
                'category_id'  => $category->id,
                'code'         => 'LEG-002',
                'product_name' => 'Legacy Gadget',
                'type'         => ProductType::PRODUCT->value,
                'price'        => 19.99,
                'cost_price'   => 7.5,
                'description'  => "Line one\nLine two",
            ])
            ->call('create');

        /* Assert */
        $component
            ->assertHasNoFormErrors()
            ->assertRedirect(ProductResource::getUrl('index'));
        $product = Product::query()->where('code', 'LEG-002')->firstOrFail();
        $this->assertSame('Legacy Gadget', $product->product_name);
        $this->assertEqualsWithDelta(7.5, (float) $product->cost_price, 0.0001);
        $this->assertSame("Line one\nLine two", $product->description);
    }

    #[Test]
    #[Group('legacy-layout')]
    public function it_shows_the_product_number_and_name_in_the_edit_panel_heading_and_returns_to_the_index_after_saving(): void
    {
        /* Arrange */
        $product = $this->createProduct(['product_name' => 'Heading Product', 'cost_price' => 3]);

        /* Act */
        $component = Livewire::actingAs($this->user)
            ->test(EditProduct::class, ['record' => $product->id])
            ->assertSeeHtml('#' . $product->id . '&nbsp;Heading Product')
            ->assertFormSet(['product_name' => 'Heading Product'])
            ->fillForm(['cost_price' => 4.25])
            ->call('save');

        /* Assert */
        $component
            ->assertHasNoFormErrors()
            ->assertRedirect(ProductResource::getUrl('index'));
        $this->assertEqualsWithDelta(4.25, (float) $product->refresh()->cost_price, 0.0001);
    }

    #[Test]
    #[Group('legacy-layout')]
    public function it_renders_the_product_lookup_table_with_a_checkbox_per_product(): void
    {
        /* Arrange */
        $product = $this->createProduct(['product_name' => 'Lookup Product', 'code' => 'LOOK-1', 'price' => 12.5]);

        /* Act */
        $html = view('products::filament.company.resources.products.partials.product-lookup-table', [
            'products' => Product::query()->with('productCategory')->get(),
            'model'    => 'productIds',
        ])->render();

        /* Assert */
        $this->assertStringContainsString('id="products_table"', $html);
        $this->assertStringContainsString('name="product_ids[]" value="' . $product->id . '"', $html);
        $this->assertStringContainsString('wire:model="productIds"', $html);
        $this->assertStringContainsString('LOOK-1', $html);
        $this->assertStringContainsString('Lookup Product', $html);
        $this->assertStringContainsString($product->productCategory->category_name, $html);
        $this->assertStringContainsString('12.50', $html);
    }

    #[Test]
    #[Group('legacy-layout')]
    public function it_renders_the_legacy_families_table_and_finds_a_family_through_the_table_search(): void
    {
        /* Arrange */
        $hardware = ProductCategory::factory()->for($this->company)->create(['category_name' => 'Hardware']);
        $software = ProductCategory::factory()->for($this->company)->create(['category_name' => 'Software']);

        /* Act */
        $component = Livewire::actingAs($this->user)->test(ListProductCategories::class);

        /* Assert */
        $component
            ->assertSuccessful()
            ->assertActionDoesNotExist('create')
            ->assertSeeHtml('href="' . ProductCategoryResource::getUrl('create') . '"')
            ->assertSeeHtml('href="' . ProductCategoryResource::getUrl('edit', ['record' => $hardware]) . '"')
            ->assertSeeHtml("mountTableAction('delete', '{$hardware->id}')")
            ->assertSee('Hardware')
            ->assertSee('Software')
            ->searchTable('Softw')
            ->assertCanSeeTableRecords([$software])
            ->assertCanNotSeeTableRecords([$hardware]);
    }

    #[Test]
    #[Group('legacy-layout')]
    public function it_returns_to_the_families_index_after_saving_a_family_on_the_edit_page(): void
    {
        /* Arrange */
        $family = ProductCategory::factory()->for($this->company)->create(['category_name' => 'Old name']);

        /* Act */
        $component = Livewire::actingAs($this->user)
            ->test(EditProductCategory::class, ['record' => $family->id])
            ->assertSeeHtml('id="btn-submit"')
            ->fillForm(['category_name' => 'New name'])
            ->call('save');

        /* Assert */
        $component
            ->assertHasNoFormErrors()
            ->assertRedirect(ProductCategoryResource::getUrl('index'));
        $this->assertDatabaseHas('product_categories', ['id' => $family->id, 'category_name' => 'New name']);
    }

    #[Test]
    #[Group('legacy-layout')]
    public function it_renders_the_legacy_units_table_with_a_link_to_the_create_page(): void
    {
        /* Arrange */
        $unit = ProductUnit::factory()->for($this->company)->create(['unit_name' => 'Crate', 'unit_name_plrl' => 'Crates']);

        /* Act */
        $component = Livewire::actingAs($this->user)->test(ListProductUnits::class);

        /* Assert */
        $component
            ->assertSuccessful()
            ->assertActionDoesNotExist('create')
            ->assertSeeHtml('href="' . ProductUnitResource::getUrl('create') . '"')
            ->assertSeeHtml('href="' . ProductUnitResource::getUrl('edit', ['record' => $unit]) . '"')
            ->assertSeeHtml("mountTableAction('delete', '{$unit->id}')")
            ->assertSee('Crate')
            ->assertSee('Crates');
    }

    #[Test]
    #[Group('legacy-layout')]
    public function it_returns_to_the_units_index_after_creating_a_unit_on_the_create_page(): void
    {
        /* Act */
        $component = Livewire::actingAs($this->user)
            ->test(CreateProductUnit::class)
            ->assertSeeHtml('id="btn-submit"')
            ->fillForm(['unit_name' => 'Pallet', 'unit_name_plrl' => 'Pallets'])
            ->call('create');

        /* Assert */
        $component
            ->assertHasNoFormErrors()
            ->assertRedirect(ProductUnitResource::getUrl('index'));
        $this->assertDatabaseHas('product_units', ['unit_name' => 'Pallet', 'unit_name_plrl' => 'Pallets']);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function createProduct(array $attributes = []): Product
    {
        $category = ProductCategory::factory()->for($this->company)->create(['category_name' => 'Legacy Family']);

        return Product::factory()->for($this->company)->create(array_merge([
            'category_id' => $category->id,
            'type'        => ProductType::PRODUCT->value,
        ], $attributes));
    }
}
