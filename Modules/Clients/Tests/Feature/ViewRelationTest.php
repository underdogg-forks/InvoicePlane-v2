<?php

namespace Modules\Clients\Tests\Feature;

use Illuminate\Support\Str;
use Livewire\Livewire;
use Modules\Clients\Exceptions\RelationHasLinkedRecordsException;
use Modules\Clients\Filament\Company\Resources\Relations\Pages\ViewRelation;
use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
use Modules\Clients\Models\Relation;
use Modules\Clients\Services\RelationService;
use Modules\Core\Tests\AbstractCompanyPanelTestCase;
use Modules\Invoices\Models\Invoice;
use Modules\Payments\Models\Payment;
use Modules\Quotes\Models\Quote;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(ViewRelation::class)]
#[CoversClass(RelationService::class)]
class ViewRelationTest extends AbstractCompanyPanelTestCase
{
    #[Test]
    public function it_renders_the_client_view_page(): void
    {
        /* Arrange */
        $customer = Relation::factory()->for($this->company)->customer()->create();

        /* Act */
        $component = Livewire::actingAs($this->user)
            ->test(ViewRelation::class, [
                'record' => $customer->getKey(),
                'tenant' => Str::lower($this->company->search_code),
            ]);

        /* Assert */
        $component->assertSuccessful();
    }

    #[Test]
    public function it_prevents_deletion_of_client_with_linked_invoices(): void
    {
        /* Arrange */
        $customer = Relation::factory()->for($this->company)->customer()->create();
        Invoice::factory()->for($this->company)->create(['customer_id' => $customer->id]);

        /* Act & Assert */
        $this->expectException(RelationHasLinkedRecordsException::class);

        app(RelationService::class)->deleteRelation($customer);
    }

    #[Test]
    public function it_prevents_deletion_of_client_with_linked_quotes(): void
    {
        /* Arrange */
        $customer = Relation::factory()->for($this->company)->customer()->create();
        Quote::factory()->for($this->company)->create(['prospect_id' => $customer->id]);

        /* Act & Assert */
        $this->expectException(RelationHasLinkedRecordsException::class);

        app(RelationService::class)->deleteRelation($customer);
    }

    #[Test]
    public function it_allows_deletion_of_client_without_linked_records(): void
    {
        /* Arrange */
        $customer = Relation::factory()->for($this->company)->customer()->create();

        /* Act */
        app(RelationService::class)->deleteRelation($customer);

        /* Assert */
        $this->assertSoftDeleted('relations', ['id' => $customer->id]);
    }

    #[Test]
    public function it_renders_the_legacy_client_view_layout(): void
    {
        /* Arrange */
        $customer = Relation::factory()->for($this->company)->customer()->create(['company_name' => 'Legacy Layout BV']);

        /* Act */
        $component = Livewire::actingAs($this->user)
            ->test(ViewRelation::class, ['record' => $customer->getRouteKey()]);

        /* Assert — v1 clients/view: "#headerbar" title, the four v1 tabs and the totals table */
        $component
            ->assertSuccessful()
            ->assertSeeHtml('id="headerbar"')
            ->assertSeeInOrder([trans('ip.details'), trans('ip.quotes'), trans('ip.invoices'), trans('ip.payments')])
            ->assertSeeInOrder([trans('ip.total_billed'), trans('ip.total_paid'), trans('ip.total_balance')])
            ->assertSee('Legacy Layout BV');
    }

    #[Test]
    public function it_shows_what_the_client_was_billed_paid_and_still_owes(): void
    {
        /* Arrange — billed 121 + 50 = 171, paid 21, outstanding 150 */
        $customer = Relation::factory()->for($this->company)->customer()->create();
        $first    = Invoice::factory()->for($this->company)->create(['customer_id' => $customer->id, 'invoice_total' => 121]);
        Invoice::factory()->for($this->company)->create(['customer_id' => $customer->id, 'invoice_total' => 50]);
        Payment::factory()->for($this->company)->create([
            'customer_id'    => $customer->id,
            'invoice_id'     => $first->id,
            'payment_amount' => 21,
        ]);

        $someoneElse = Relation::factory()->for($this->company)->customer()->create();
        Invoice::factory()->for($this->company)->create(['customer_id' => $someoneElse->id, 'invoice_total' => 9999]);

        /* Act & Assert */
        $this->assertSame(171.0, RelationResource::legacyTotalBilled($customer));
        $this->assertSame(21.0, RelationResource::legacyTotalPaid($customer));
        $this->assertSame(150.0, RelationResource::legacyBalance($customer));
    }

    #[Test]
    public function it_adds_a_note_to_the_client(): void
    {
        /* Arrange */
        $customer = Relation::factory()->for($this->company)->customer()->create();

        /* Act */
        $component = Livewire::actingAs($this->user)
            ->test(ViewRelation::class, ['record' => $customer->getRouteKey()])
            ->set('clientNote', 'Call back on Monday')
            ->call('saveClientNote');

        /* Assert */
        $component
            ->assertHasNoErrors()
            ->assertSet('clientNote', '')
            ->assertSee('Call back on Monday');

        $this->assertDatabaseHas('notes', [
            'notable_type' => Relation::class,
            'notable_id'   => $customer->id,
            'company_id'   => $this->company->id,
            'user_id'      => $this->user->id,
            'content'      => 'Call back on Monday',
        ]);
    }

    #[Test]
    public function it_fails_to_add_an_empty_note(): void
    {
        /* Arrange */
        $customer = Relation::factory()->for($this->company)->customer()->create();

        /* Act */
        $component = Livewire::actingAs($this->user)
            ->test(ViewRelation::class, ['record' => $customer->getRouteKey()])
            ->set('clientNote', '')
            ->call('saveClientNote');

        /* Assert */
        $component->assertHasErrors(['clientNote' => 'required']);
        $this->assertDatabaseMissing('notes', ['notable_id' => $customer->id, 'notable_type' => Relation::class]);
    }

    #[Test]
    public function it_deletes_only_notes_of_the_viewed_client(): void
    {
        /* Arrange */
        $customer = Relation::factory()->for($this->company)->customer()->create();
        $other    = Relation::factory()->for($this->company)->customer()->create();

        $noteAttributes = ['company_id' => $this->company->id, 'user_id' => $this->user->id, 'noted_at' => now(), 'is_private' => false, 'title' => 'n'];
        $mine           = $customer->notes()->create($noteAttributes + ['content' => 'mine']);
        $foreign        = $other->notes()->create($noteAttributes + ['content' => 'foreign']);

        /* Act */
        Livewire::actingAs($this->user)
            ->test(ViewRelation::class, ['record' => $customer->getRouteKey()])
            ->call('deleteClientNote', $foreign->id)
            ->call('deleteClientNote', $mine->id);

        /* Assert */
        $this->assertDatabaseMissing('notes', ['id' => $mine->id]);
        $this->assertDatabaseHas('notes', ['id' => $foreign->id]);
    }
}
