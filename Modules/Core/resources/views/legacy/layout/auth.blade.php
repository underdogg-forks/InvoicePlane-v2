{{--
    Document shell of the InvoicePlane v1.7.3 session screens
    (application/modules/sessions/views/session_{login,passwordreset,new_password}.php):
    a bare white page with a centred Bootstrap ".container" — no navbar, no card.

    Used as the Filament layout of the ported auth pages (Login, RequestPasswordReset,
    ResetPassword) instead of `filament-panels::components.layout.simple`; Filament's base
    layout still supplies the <head>, assets, notifications and Livewire scripts.
--}}
@php $livewire ??= null; @endphp
<x-filament-panels::layout.base :livewire="$livewire">
    <div class="fi-simple-layout ip-legacy-auth-layout min-h-screen bg-white text-[14px] leading-[1.428571429] text-[#333]">
        <noscript>
            <div class="alert alert-danger no-margin border border-[#ebccd1] bg-[#f2dede] p-[15px] text-[#a94442]">{{ trans('ip.please_enable_js') }}</div>
        </noscript>

        <br>

        <main id="fi-main-content" tabindex="-1" class="container mx-auto w-full max-w-[1170px] px-[15px] outline-none">
            {{ $slot }}
        </main>
    </div>
</x-filament-panels::layout.base>
