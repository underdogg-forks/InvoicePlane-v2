<?php

namespace Modules\Core\Filament\Concerns;

use Illuminate\Contracts\View\View;

/**
 * For Filament pages whose `$view` is a ported InvoicePlane v1.7.3 layout.
 *
 * v1 pages carry their own "#headerbar" (title + buttons), so Filament's
 * page header (heading, breadcrumbs, header actions) is replaced by an empty
 * view. Header actions are still registered through `getHeaderActions()` —
 * that keeps them mountable (`mountAction('delete')`) from the legacy
 * headerbar buttons, with Filament's own confirmation modals.
 */
trait HasLegacyLayout
{
    public function getHeader(): ?View
    {
        return view('core::legacy.layout.no-header');
    }

    /**
     * @return array<string>
     */
    public function getBreadcrumbs(): array
    {
        return [];
    }
}
