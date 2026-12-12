{{--
    Port of InvoicePlane v1.7.3 application/modules/sessions/views/session_new_password.php
    Page class: Modules\Core\Filament\Pages\Auth\PasswordReset\ResetPassword
    (layout: core::legacy.layout.auth). Filament's resetPassword() is untouched.
    v1 posted hidden `token` / `user_id`; v2 keeps token + email as locked Livewire properties,
    shows the (read-only) email and asks for the new password twice.
--}}
<div class="fi-simple-page ip-legacy-page ip-legacy-auth mx-auto w-full md:w-2/3 lg:w-1/2">
    <x-core::legacy.panel id="password_reset">

        <h3 class="mb-[10px] mt-[20px]">{{ trans('ip.set_new_password') }}</h3>

        <br/>

        <div class="row"><x-core::legacy.alerts /></div>

        <x-core::legacy.form submit="resetPassword">

            <x-core::legacy.field name="email" />

            <x-core::legacy.field name="password" />

            <x-core::legacy.field name="passwordConfirmation" />

            <x-core::legacy.btn type="submit" variant="success" icon="key" id="btn-new-password" name="btn_new_password" value="true"
                                wire:loading.attr="disabled" wire:target="resetPassword">
                {{ trans('ip.set_new_password') }}
            </x-core::legacy.btn>

        </x-core::legacy.form>

    </x-core::legacy.panel>

    <x-filament-actions::modals />
</div>
