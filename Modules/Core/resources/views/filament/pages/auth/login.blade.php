{{--
    Port of InvoicePlane v1.7.3 application/modules/sessions/views/session_login.php
    Page class: Modules\Core\Filament\Pages\Auth\Login (layout: core::legacy.layout.auth)

    The fields are the page's real Filament form components (rate limiting, validation and the
    is_active check in Login::authenticate() are untouched); only their position is v1's.
    - v1 `login_logo` setting: v2 shows the panel's brand logo when one is configured, else the
      v1 "Login" heading.
    - v2-only "remember me" checkbox sits below the password, as in Filament's own login form.
--}}
@php $brandLogo = filament()->getBrandLogo(); @endphp
<div class="fi-simple-page ip-legacy-page ip-legacy-auth mx-auto w-full md:w-2/3 lg:w-1/2">
    <div id="login" class="px-[15px]">

        @if (filled($brandLogo) && ! ($brandLogo instanceof \Illuminate\Contracts\Support\Htmlable))
            <img src="{{ $brandLogo }}" alt="{{ filament()->getBrandName() }}" class="login-logo img-responsive mb-[20px] block h-auto max-w-full">
        @else
            <h1 class="mb-[10px] mt-[20px] text-[36px] font-medium leading-[1.1] text-[#333]">{{ trans('ip.login') }}</h1>
        @endif

        <div class="row"><x-core::legacy.alerts /></div>

        <x-core::legacy.form submit="authenticate">

            <x-core::legacy.field name="email" />

            <x-core::legacy.field name="password" />

            <x-core::legacy.field name="remember" />

            <x-core::legacy.btn type="submit" variant="primary" icon="unlock" id="btn-login" name="btn_login" value="true"
                                wire:loading.attr="disabled" wire:target="authenticate">
                {{ trans('ip.login') }}
            </x-core::legacy.btn>
            @if (filament()->hasPasswordReset())
                <x-core::legacy.btn :href="filament()->getRequestPasswordResetUrl()" id="btn-forgot-password">
                    {{ trans('ip.forgot_your_password') }}
                </x-core::legacy.btn>
            @endif

        </x-core::legacy.form>

    </div>

    <x-filament-actions::modals />
</div>
