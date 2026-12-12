<?php

namespace Modules\Core\Filament\Pages\Auth\PasswordReset;

use Filament\Auth\Pages\PasswordReset\ResetPassword as BaseResetPassword;

/**
 * v1 sessions/passwordreset (new password step): Filament's reset page in the v1 layout.
 * Only the presentation changes — resetPassword() and its rate limiting are Filament's.
 */
class ResetPassword extends BaseResetPassword
{
    protected static string $layout = 'core::legacy.layout.auth';

    protected string $view = 'core::filament.pages.auth.reset-password';
}
