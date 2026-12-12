<?php

namespace Modules\Core\Filament\Livewire;

use Filament\Livewire\Sidebar;
use Illuminate\Contracts\View\View;
use Modules\Core\Support\LegacyMenu;

/**
 * The InvoicePlane v1.7.3 icon sidebar (layout/includes/sidebar.php),
 * plugged in as the panel's sidebar Livewire component.
 */
class LegacySidebar extends Sidebar
{
    public function render(): View
    {
        return view('core::legacy.layout.sidebar', [
            'items' => LegacyMenu::sidebar(),
        ]);
    }
}
