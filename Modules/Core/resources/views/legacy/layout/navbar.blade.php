{{--
    Port of InvoicePlane v1.7.3 application/modules/layout/views/includes/navbar.php
    (Bootstrap 3 ".navbar.navbar-inverse") to Blade + Tailwind + Alpine.

    Rendered by Modules\Core\Filament\Livewire\LegacyNavbar, the panel's topbar component.
--}}
<nav class="navbar navbar-inverse fi-topbar-legacy sticky top-0 z-30 min-h-[50px] border-b border-[#080808] bg-[#222] text-[14px] leading-[20px]"
     role="navigation" x-data="{ navOpen: false, dropdown: null }" x-on:click.outside="dropdown = null"
     x-on:keydown.escape.window="dropdown = null">
    <div class="container-fluid flex flex-wrap items-stretch px-[15px] lg:flex-nowrap">

        <div class="navbar-header flex w-full justify-end py-[8px] lg:hidden">
            <button type="button" class="navbar-toggle rounded-[4px] border border-[#333] px-[8px] py-[6px] text-[#9d9d9d] hover:border-[#080808] hover:text-white"
                    x-on:click="navOpen = ! navOpen">
                <span class="sr-only">Toggle navigation</span>
                {{ trans('ip.menu') }} &nbsp; <x-core::legacy.icon name="bars" />
            </button>
        </div>

        <div id="ip-navbar-collapse" class="navbar-collapse w-full flex-col lg:flex lg:flex-row lg:items-stretch"
             x-bind:class="navOpen ? 'flex' : 'hidden lg:flex'">

            <ul class="nav navbar-nav m-0 flex list-none flex-col p-0 lg:flex-row">
                @foreach ($menu as $index => $entry)
                    @if (isset($entry['url']))
                        <li>
                            <a href="{{ $entry['url'] }}"
                               class="block px-[15px] py-[15px] text-[#9d9d9d] no-underline hover:bg-transparent hover:text-white">
                                <span class="lg:hidden xl:inline">{{ $entry['label'] }}</span>
                                <x-core::legacy.icon :name="$entry['icon']" size="w-[15px] h-[15px]" class="hidden lg:inline-block xl:hidden" />
                            </a>
                        </li>
                    @else
                        <li class="dropdown relative">
                            <a href="#" class="dropdown-toggle flex items-center px-[15px] py-[15px] text-[#9d9d9d] no-underline hover:text-white"
                               x-on:click.prevent="dropdown = (dropdown === {{ $index }} ? null : {{ $index }})"
                               x-bind:class="dropdown === {{ $index }} ? 'bg-[#080808] !text-white' : ''">
                                <x-core::legacy.icon name="caret-down" size="w-[12px] h-[12px]" /> &nbsp;
                                <span class="lg:hidden xl:inline">{{ $entry['label'] }}</span>
                                <x-core::legacy.icon :name="$entry['icon']" size="w-[15px] h-[15px]" class="hidden lg:inline-block xl:hidden" />
                            </a>
                            <ul class="dropdown-menu z-[1000] m-0 min-w-[160px] list-none rounded-b-[4px] border border-[rgba(0,0,0,.15)] bg-white py-[5px] text-[14px] shadow-[0_6px_12px_rgba(0,0,0,.175)] lg:absolute lg:left-0 lg:top-full"
                                x-show="dropdown === {{ $index }}" x-cloak>
                                @foreach ($entry['items'] as $item)
                                    @if ($item['divider'] ?? false)
                                        <li role="separator" class="divider my-[9px] h-px overflow-hidden bg-[#e5e5e5]"></li>
                                    @else
                                        <li><a href="{{ $item['url'] }}" class="block whitespace-nowrap px-[20px] py-[3px] leading-[1.428571429] text-[#333] no-underline hover:bg-[#f5f5f5] hover:text-[#262626]">{{ $item['label'] }}</a></li>
                                    @endif
                                @endforeach
                            </ul>
                        </li>
                    @endif
                @endforeach
            </ul>

            @if ($filterDisplay)
                {{-- v1 filter/jquery_filter.php: typing here filters the index table below. --}}
                <form class="navbar-form navbar-left flex items-center px-[15px] py-[8px]" role="search" onsubmit="return false;">
                    <div class="form-group">
                        <input id="filter" type="text" autocomplete="off"
                               class="search-query form-control h-[34px] w-full rounded-[4px] border border-[#ccc] bg-white px-[12px] py-[6px] text-[14px] text-[#555] shadow-[inset_0_1px_1px_rgba(0,0,0,.075)] placeholder:text-[#999] focus:border-[#66afe9] focus:outline-none lg:w-[200px]"
                               placeholder="{{ $filterPlaceholder }}"
                               x-on:input.debounce.400ms="window.dispatchEvent(new CustomEvent('ip-legacy-filter', { detail: $event.target.value }))">
                    </div>
                </form>
            @endif

            <ul class="nav navbar-nav navbar-right m-0 flex list-none flex-col p-0 lg:ml-auto lg:flex-row">
                <li>
                    <a href="https://wiki.invoiceplane.com/" target="_blank" rel="noopener" class="tip icon flex items-center px-[15px] py-[15px] text-[#9d9d9d] no-underline hover:text-white"
                       title="{{ trans('ip.documentation') }}">
                        <x-core::legacy.icon name="question-circle" size="w-[15px] h-[15px]" />
                        <span class="lg:hidden">&nbsp;{{ trans('ip.documentation') }}</span>
                    </a>
                </li>

                @if ($settingsMenu !== [])
                    <li class="dropdown relative">
                        <a href="#" class="tip icon dropdown-toggle flex items-center px-[15px] py-[15px] text-[#9d9d9d] no-underline hover:text-white"
                           title="{{ trans('ip.settings') }}"
                           x-on:click.prevent="dropdown = (dropdown === 'settings' ? null : 'settings')"
                           x-bind:class="dropdown === 'settings' ? 'bg-[#080808] !text-white' : ''">
                            <x-core::legacy.icon name="cogs" size="w-[15px] h-[15px]" />
                            <span class="lg:hidden">&nbsp;{{ trans('ip.settings') }}</span>
                        </a>
                        <ul class="dropdown-menu z-[1000] m-0 min-w-[160px] list-none rounded-b-[4px] border border-[rgba(0,0,0,.15)] bg-white py-[5px] text-[14px] shadow-[0_6px_12px_rgba(0,0,0,.175)] lg:absolute lg:right-0 lg:top-full"
                            x-show="dropdown === 'settings'" x-cloak>
                            @foreach ($settingsMenu as $item)
                                @if ($item['divider'] ?? false)
                                    <li class="divider my-[9px] hidden h-px overflow-hidden bg-[#e5e5e5] lg:block"></li>
                                @else
                                    <li><a href="{{ $item['url'] }}" class="block whitespace-nowrap px-[20px] py-[3px] leading-[1.428571429] text-[#333] no-underline hover:bg-[#f5f5f5] hover:text-[#262626]">{{ $item['label'] }}</a></li>
                                @endif
                            @endforeach
                        </ul>
                    </li>
                @endif

                @php
                    $user = filament()->auth()->user();
                    $userName = $user ? filament()->getUserName($user) : '';
                    $tenantName = filament()->getTenant() ? filament()->getTenantName(filament()->getTenant()) : null;
                    $userTitle = $userName . ($tenantName ? ' (' . $tenantName . ')' : '');
                @endphp
                <li>
                    <a href="{{ $profileUrl ?? '#' }}" class="tip icon flex items-center px-[15px] py-[15px] text-[#9d9d9d] no-underline hover:text-white"
                       title="{{ $userTitle }}">
                        <x-core::legacy.icon name="user" size="w-[15px] h-[15px]" />
                        <span class="lg:hidden">&nbsp;{{ $userTitle }}</span>
                    </a>
                </li>
                <li>
                    <form method="post" action="{{ $logoutUrl }}" class="inline">
                        @csrf
                        <button type="submit" class="tip icon logout flex cursor-pointer items-center border-0 bg-transparent p-[15px] text-[#9d9d9d] hover:text-white"
                                title="{{ trans('ip.logout') }}">
                            <x-core::legacy.icon name="power-off" size="w-[15px] h-[15px]" />
                            <span class="lg:hidden">&nbsp;{{ trans('ip.logout') }}</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <x-filament-actions::modals />
</nav>
