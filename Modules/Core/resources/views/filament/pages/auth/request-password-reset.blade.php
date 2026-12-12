{{--
    Port of InvoicePlane v1.7.3 application/modules/sessions/views/session_passwordreset.php
    Page class: Modules\Core\Filament\Pages\Auth\PasswordReset\RequestPasswordReset
    (layout: core::legacy.layout.auth). Filament's request() — rate limit, broker, notification —
    is untouched. v2-only: a "Login" link back to the login page next to the reset button.
--}}
<div class="fi-simple-page ip-legacy-page ip-legacy-auth mx-auto w-full md:w-2/3 lg:w-1/2">
    <x-core::legacy.panel id="password_reset">

        <div class="row"><x-core::legacy.alerts /></div>

        <h3 class="mb-[10px] mt-[20px]">{{ trans('ip.password_reset') }}</h3>

        <br/>

        <p class="mb-[10px]">{{ trans('ip.password_reset_info') }}</p>

        <x-core::legacy.form submit="request">

            <x-core::legacy.field name="email" />

            <x-core::legacy.btn type="submit" variant="danger" icon="key" id="btn-reset" name="btn_reset" value="true"
                                wire:loading.attr="disabled" wire:target="request">
                {{ trans('ip.reset_password') }}
            </x-core::legacy.btn>
            @if (filament()->hasLogin())
                <x-core::legacy.btn :href="filament()->getLoginUrl()" id="btn-back-to-login">
                    {{ trans('ip.login') }}
                </x-core::legacy.btn>
            @endif

        </x-core::legacy.form>

    </x-core::legacy.panel>

    <x-filament-actions::modals />
</div>
