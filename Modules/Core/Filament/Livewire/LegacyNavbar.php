<?php

namespace Modules\Core\Filament\Livewire;

use Filament\Livewire\Topbar;
use Illuminate\Contracts\View\View;
use Modules\Core\Support\LegacyMenu;

/**
 * The InvoicePlane v1.7.3 top navigation bar (layout/includes/navbar.php),
 * plugged in as the panel's topbar Livewire component.
 */
class LegacyNavbar extends Topbar
{
    public function render(): View
    {
        return view('core::legacy.layout.navbar', [
            'menu'              => LegacyMenu::navbar(),
            'settingsMenu'      => LegacyMenu::settings(),
            'filterDisplay'     => LegacyMenu::currentPageHasFilter(),
            'filterPlaceholder' => LegacyMenu::filterPlaceholder(),
            'profileUrl'        => LegacyMenu::profileUrl(),
            'logoutUrl'         => filament()->getLogoutUrl(),
        ]);
    }
}
