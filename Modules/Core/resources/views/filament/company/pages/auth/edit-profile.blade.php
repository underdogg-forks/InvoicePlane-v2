{{--
    Port of InvoicePlane v1.7.3 application/modules/users/views/form.php (the user's own account:
    "Account Information" panel) and application/modules/users/views/form_change_password.php
    ("Change Password" panel).
    Page class: Modules\Core\Filament\Company\Pages\Auth\EditProfile

    v1 -> v2 fields: user_name -> name, user_email -> email, user_language -> language,
    user_password / user_passwordv -> password / password_confirmation (the verify field appears
    once a new password is typed). v2-only: avatar (placed in "Account Information").
    Omitted (no v2 user column): user_company, user_type, and the v1 Address, Tax Information,
    Bank Information, Sumex, Contact Information and Custom Fields panels.
--}}
<x-core::legacy.page>
    <x-core::legacy.form submit="save">
        <x-core::legacy.headerbar :title="trans('ip.user_form')">
            <x-core::legacy.header-buttons :cancel-url="filament()->getUrl(filament()->getTenant())" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>
            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="6" class="lg:col-start-4">

                    <x-core::legacy.alerts />

                    <div id="userInfo">
                        <x-core::legacy.panel :heading="trans('ip.account_information')">
                            <x-core::legacy.field name="name" />
                            <x-core::legacy.field name="email" />
                            <x-core::legacy.field name="language" />
                            <x-core::legacy.field name="avatar" />
                        </x-core::legacy.panel>

                        <x-core::legacy.panel :heading="trans('ip.change_password')">
                            <x-core::legacy.field name="password" />
                            <x-core::legacy.field name="password_confirmation" />
                        </x-core::legacy.panel>
                    </div>

                </x-core::legacy.col>
            </x-core::legacy.row>
        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
