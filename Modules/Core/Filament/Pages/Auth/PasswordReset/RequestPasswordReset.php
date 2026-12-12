<?php

namespace Modules\Core\Filament\Pages\Auth\PasswordReset;

use Filament\Auth\Pages\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;

/**
 * v1 sessions/passwordreset: Filament's password-reset request page in the v1 layout.
 * Only the presentation changes — request(), rate limiting and the notification are Filament's.
 */
class RequestPasswordReset extends BaseRequestPasswordReset
{
    protected static string $layout = 'core::legacy.layout.auth';

    protected string $view = 'core::filament.pages.auth.request-password-reset';
}
