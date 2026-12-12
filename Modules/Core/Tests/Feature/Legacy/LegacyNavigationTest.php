<?php

namespace Modules\Core\Tests\Feature\Legacy;

use Livewire\Livewire;
use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
use Modules\Core\Enums\Permission;
use Modules\Core\Enums\UserRole;
use Modules\Core\Filament\Livewire\LegacyNavbar;
use Modules\Core\Filament\Livewire\LegacySidebar;
use Modules\Core\Models\User;
use Modules\Core\Support\LegacyMenu;
use Modules\Core\Tests\AbstractCompanyPanelTestCase;
use Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource;
use Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

/**
 * The InvoicePlane v1.7.3 navbar / icon sidebar that replace Filament's
 * topbar and sidebar on the legacy-layouts branch.
 */
#[CoversClass(LegacyMenu::class)]
#[CoversClass(LegacyNavbar::class)]
#[CoversClass(LegacySidebar::class)]
class LegacyNavigationTest extends AbstractCompanyPanelTestCase
{
    #[Test]
    public function it_builds_the_v1_navbar_dropdowns_in_v1_order(): void
    {
        /* Arrange */
        $this->actingAs($this->user);

        /* Act */
        $labels = array_column(LegacyMenu::navbar(), 'label');

        /* Assert — v1 order: Dashboard, Clients, Quotes, Invoices, Payments, Products, Tasks, … */
        $expectedStart = [
            trans('ip.dashboard'),
            trans('ip.clients'),
            trans('ip.quotes'),
            trans('ip.invoices'),
            trans('ip.payments'),
            trans('ip.products'),
            trans('ip.tasks'),
        ];
        $this->assertSame($expectedStart, array_slice($labels, 0, count($expectedStart)));
    }

    #[Test]
    public function it_links_the_clients_dropdown_to_the_create_and_index_pages(): void
    {
        /* Arrange */
        $this->actingAs($this->user);

        /* Act */
        $clients = collect(LegacyMenu::navbar())->firstWhere('label', trans('ip.clients'));

        /* Assert */
        $this->assertNotNull($clients);
        $this->assertSame(
            [
                trans('ip.add_client')   => RelationResource::getUrl('create'),
                trans('ip.view_clients') => RelationResource::getUrl('index'),
            ],
            collect($clients['items'])->take(2)->pluck('url', 'label')->all(),
        );
    }

    #[Test]
    public function it_hides_menu_entries_the_user_may_not_access(): void
    {
        /* Arrange — a company member holding only the "view relations" permission */
        /** @var User $limited */
        $limited = User::factory()->create(['is_active' => true]);
        $limited->companies()->attach($this->company->id);
        $limited->assignRole(UserRole::CUSTOMER->value);
        $limited->syncPermissions([Permission::VIEW_RELATIONS->value]);
        $limited->roles()->detach();
        $this->actingAs($limited);

        /* Act */
        $menu    = collect(LegacyMenu::navbar());
        $clients = $menu->firstWhere('label', trans('ip.clients'));

        /* Assert — may list clients, may not create them, sees no invoice/quote menus */
        $this->assertNotNull($clients);
        $this->assertSame([trans('ip.view_clients')], collect($clients['items'])->pluck('label')->all());
        $this->assertNull($menu->firstWhere('label', trans('ip.invoices')));
        $this->assertNull($menu->firstWhere('label', trans('ip.quotes')));
    }

    #[Test]
    public function it_never_emits_leading_trailing_or_double_dividers(): void
    {
        /* Arrange */
        $this->actingAs($this->user);

        /* Act */
        $groups   = array_filter(LegacyMenu::navbar(), fn (array $entry): bool => isset($entry['items']));
        $groups[] = ['items' => LegacyMenu::settings()];

        /* Assert */
        foreach ($groups as $group) {
            $dividers = array_map(fn (array $item): bool => (bool) ($item['divider'] ?? false), $group['items']);

            if ($dividers === []) {
                continue;
            }

            $this->assertFalse($dividers[0], 'menu starts with a divider');
            $this->assertFalse(end($dividers), 'menu ends with a divider');

            foreach ($dividers as $index => $isDivider) {
                $this->assertFalse($isDivider && ($dividers[$index + 1] ?? false), 'two dividers in a row');
            }
        }
    }

    #[Test]
    public function it_renders_the_v1_navbar_with_links_settings_and_a_post_logout_form(): void
    {
        /* Act */
        $component = Livewire::actingAs($this->user)->test(LegacyNavbar::class);

        /* Assert */
        $component
            ->assertSuccessful()
            ->assertSeeHtml('class="navbar navbar-inverse')
            ->assertSeeHtml('id="ip-navbar-collapse"')
            ->assertSee(trans('ip.view_clients'))
            ->assertSee(trans('ip.view_invoices'))
            ->assertSee(trans('ip.view_quotes'))
            ->assertSeeHtml('href="' . e(InvoiceResource::getUrl('index')) . '"')
            ->assertSeeHtml('href="' . e(QuoteResource::getUrl('index')) . '"')
            ->assertSeeHtml('action="' . e(filament()->getLogoutUrl()) . '"')
            ->assertSeeHtml('name="_token"');
    }

    #[Test]
    public function it_renders_the_v1_icon_sidebar_with_one_link_per_module(): void
    {
        /* Arrange */
        $this->actingAs($this->user);
        $items = LegacyMenu::sidebar();

        /* Act */
        $component = Livewire::actingAs($this->user)->test(LegacySidebar::class);

        /* Assert */
        $this->assertNotEmpty($items);
        $component->assertSuccessful()->assertSeeHtml('class="sidebar ');

        foreach ($items as $item) {
            $component->assertSeeHtml('href="' . e($item['url']) . '"');
            $component->assertSeeHtml('title="' . e($item['label']) . '"');
        }
    }
}
