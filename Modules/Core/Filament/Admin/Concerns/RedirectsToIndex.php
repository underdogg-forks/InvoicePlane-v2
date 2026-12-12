<?php

namespace Modules\Core\Filament\Admin\Concerns;

/**
 * v1 forms return to the index after Save (and Cancel links there too).
 * For CreateRecord / EditRecord pages of the admin panel resources.
 */
trait RedirectsToIndex
{
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
