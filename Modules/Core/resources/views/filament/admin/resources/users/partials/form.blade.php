{{--
    Port of InvoicePlane v1.7.3 application/modules/users/views/form.php and
    users/views/form_change_password.php.
    Shared by the create and edit pages (v1 used one form view for both).

    $submit: Livewire method that persists the form ("create" / "save").
    Every input is the resource's own Filament form field (UserForm): name, e-mail, password
    (v1 "Account Information" panel) plus the v2-only "e-mail verified at".
    On the edit page the password sits in its own "Change Password" panel (v1 linked to the
    separate form_change_password view; in v2 an optional password field on the edit form does that job).
    v1 fields with no v2 column / form field are not shown: company, verify password, language,
    user type, address, tax, bank, SUMEX, contact panels, custom fields, and the user ↔ client
    assignment (v1 user_clients module — v2 has no users.relation_id).
--}}
@php $resource = static::getResource(); @endphp
<x-core::legacy.page>
    <x-core::legacy.form :submit="$submit">

        <x-core::legacy.headerbar :title="trans('ip.user_form')">
            <x-core::legacy.header-buttons :cancel-url="$resource::getUrl('index')" />
        </x-core::legacy.headerbar>

        <x-core::legacy.content>
            <x-core::legacy.row>
                <x-core::legacy.col xs="12" md="6" class="lg:col-start-4">

                    <x-core::legacy.alerts />

                    <div id="userInfo">

                        <x-core::legacy.panel :heading="trans('ip.account_information')" :no-margin="$submit === 'create'">
                            <x-core::legacy.field name="name" />
                            <x-core::legacy.field name="email" />
                            @if ($submit === 'create')
                                <x-core::legacy.field name="password" />
                            @endif
                            <x-core::legacy.field name="email_verified_at" no-margin />
                        </x-core::legacy.panel>

                        @if ($submit !== 'create')
                            <x-core::legacy.panel :heading="trans('ip.change_password')" no-margin>
                                <x-core::legacy.field name="password" no-margin />
                            </x-core::legacy.panel>
                        @endif

                    </div>

                </x-core::legacy.col>
            </x-core::legacy.row>
        </x-core::legacy.content>
    </x-core::legacy.form>
</x-core::legacy.page>
