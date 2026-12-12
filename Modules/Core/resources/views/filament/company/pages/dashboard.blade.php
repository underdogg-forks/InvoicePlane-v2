{{--
    Port of InvoicePlane v1.7.3 application/modules/dashboard/views/index.php
    Page class: Modules\Core\Filament\Company\Pages\Dashboard

    v1 -> v2 notes:
    - v1 had no "#headerbar" on the dashboard; neither has this page.
    - Quick actions: v1 "create quote" / "create invoice" opened modals; v2 creates them on
      their create pages, so the buttons link there.
    - v1 setting `disable_quickactions` and `projects_enabled` have no v2 setting: quick actions
      are always shown, the projects / tasks row is shown to users who may view them.
    - Overview periods come from the company settings `quote_overview_period` /
      `invoice_overview_period` (v1 keys, v1 default "this month").
    - Recent quotes / invoices reuse the quote / invoice table partials of their modules
      (embedded mode); when a partial does not exist the v1 dashboard table is rendered.
    - v1 PDF download column: only rendered by the fallback tables' modules when they offer it.
--}}
@php
    use Modules\Clients\Filament\Company\Resources\Relations\RelationResource;
    use Modules\Core\Support\LegacyFormat;

    $quoteResource = 'Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource';
    $invoiceResource = 'Modules\Invoices\Filament\Company\Resources\Invoices\InvoiceResource';
    $paymentResource = 'Modules\Payments\Filament\Company\Resources\Payments\PaymentResource';
    $projectResource = 'Modules\Projects\Filament\Company\Resources\Projects\ProjectResource';
    $taskResource = 'Modules\Projects\Filament\Company\Resources\Tasks\TaskResource';

    $quickActions = array_filter([
        ['icon' => 'user', 'label' => trans('ip.add_client'), 'class' => 'add-client', 'url' => $this->allows(\Modules\Core\Enums\Permission::CREATE_RELATIONS) ? $this->resourceUrl(RelationResource::class, 'create') : null],
        ['icon' => 'file', 'label' => trans('ip.create_quote'), 'class' => 'create-quote', 'url' => $this->allows(\Modules\Core\Enums\Permission::CREATE_QUOTES) ? $this->resourceUrl($quoteResource, 'create') : null],
        ['icon' => 'file-text', 'label' => trans('ip.create_invoice'), 'class' => 'create-invoice', 'url' => $this->allows(\Modules\Core\Enums\Permission::CREATE_INVOICES) ? $this->resourceUrl($invoiceResource, 'create') : null],
        ['icon' => 'credit-card', 'label' => trans('ip.enter_payment'), 'class' => 'enter-payment', 'url' => $this->allows(\Modules\Core\Enums\Permission::CREATE_PAYMENTS) ? $this->resourceUrl($paymentResource, 'create') : null],
    ], fn (array $action): bool => filled($action['url']));

    $quoteTable = 'quotes::filament.company.resources.quotes.partials.quote-table';
    $invoiceTable = 'invoices::filament.company.resources.invoices.partials.invoice-table';
@endphp
<x-core::legacy.page>
    <x-core::legacy.content>
        <x-core::legacy.alerts />

        @if ($quickActions !== [])
            <x-core::legacy.row>
                <x-core::legacy.col xs="12">

                    <x-core::legacy.panel id="panel-quick-actions" class="quick-actions" flush>
                        <x-slot:heading><b>{{ trans('ip.quick_actions') }}</b></x-slot:heading>

                        <div class="btn-group btn-group-justified no-margin flex w-full [&>*+*]:border-l [&>*+*]:border-[#ddd]">
                            @foreach ($quickActions as $action)
                                <a href="{{ $action['url'] }}"
                                   class="{{ $action['class'] }} btn btn-default flex flex-1 items-center justify-center gap-[6px] bg-white px-[12px] py-[6px] text-[14px] leading-[1.428571429] !text-[#333] !no-underline hover:bg-[#e6e6e6]">
                                    <x-core::legacy.icon :name="$action['icon']" class="fa-margin" />
                                    <span class="hidden sm:inline">{{ $action['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </x-core::legacy.panel>

                </x-core::legacy.col>
            </x-core::legacy.row>
        @endif

        <x-core::legacy.row>
            @if ($canQuotes)
                <x-core::legacy.col xs="12" md="6">

                    <x-core::legacy.panel id="panel-quote-overview" class="overview" flush>
                        <x-slot:heading>
                            <b><x-core::legacy.icon name="bar-chart" class="fa-margin" /> {{ trans('ip.quote_overview') }}</b>
                            <span class="pull-right text-muted text-[#777]">{{ trans('ip.' . $quoteStatusPeriod) }}</span>
                        </x-slot:heading>

                        <x-core::legacy.table hover bordered condensed no-margin class="!border-0">
                            @foreach ($quoteStatusTotals as $total)
                                <tr data-status="{{ $total['status'] }}">
                                    <td>
                                        @if ($href = $this->resourceUrl($quoteResource, 'index', ['tab' => $total['status']]))
                                            <a href="{{ $href }}">{{ $total['label'] }}</a>
                                        @else
                                            {{ $total['label'] }}
                                        @endif
                                    </td>
                                    <td class="amount">
                                        <span class="{{ $total['status'] }}">{{ LegacyFormat::currency($total['sum_total']) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </x-core::legacy.table>
                    </x-core::legacy.panel>

                </x-core::legacy.col>
            @endif
            @if ($canInvoices)
                <x-core::legacy.col xs="12" md="6">

                    <x-core::legacy.panel id="panel-invoice-overview" class="overview" flush>
                        <x-slot:heading>
                            <b><x-core::legacy.icon name="bar-chart" class="fa-margin" /> {{ trans('ip.invoice_overview') }}</b>
                            <span class="pull-right text-muted text-[#777]">{{ trans('ip.' . $invoiceStatusPeriod) }}</span>
                        </x-slot:heading>

                        <x-core::legacy.table hover bordered condensed no-margin class="!border-0">
                            @foreach ($invoiceStatusTotals as $total)
                                <tr data-status="{{ $total['status'] }}">
                                    <td>
                                        @if ($href = $this->resourceUrl($invoiceResource, 'index', ['tab' => $total['status']]))
                                            <a href="{{ $href }}">{{ $total['label'] }}</a>
                                        @else
                                            {{ $total['label'] }}
                                        @endif
                                    </td>
                                    <td class="amount">
                                        <span class="{{ $total['status'] }}">{{ LegacyFormat::currency($total['sum_total']) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </x-core::legacy.table>
                    </x-core::legacy.panel>

                    @if ($overdueCount === 0)
                        <div id="panel-overdue-invoices" class="panel panel-default panel-heading mb-[20px] rounded-[4px] border border-[#ddd] bg-[#f5f5f5] px-[15px] py-[10px]">
                            <span class="text-muted text-[#777]">{{ trans('ip.no_overdue_invoices') }}</span>
                        </div>
                    @else
                        <div id="panel-overdue-invoices" class="panel panel-danger panel-heading mb-[20px] flex items-center justify-between rounded-[4px] border border-[#ebccd1] bg-[#f2dede] px-[15px] py-[10px]">
                            @if ($href = $this->resourceUrl($invoiceResource, 'index', ['tab' => 'overdue']))
                                <a href="{{ $href }}" class="text-danger !text-[#a94442]"><x-core::legacy.icon name="external-link" /> {{ trans('ip.overdue_invoices') }}</a>
                            @else
                                <span class="text-danger text-[#a94442]">{{ trans('ip.overdue_invoices') }}</span>
                            @endif
                            <span class="pull-right text-danger text-[#a94442]">{{ LegacyFormat::currency($overdueTotal) }}</span>
                        </div>
                    @endif

                </x-core::legacy.col>
            @endif
        </x-core::legacy.row>

        <x-core::legacy.row>
            @if ($canQuotes)
                <x-core::legacy.col xs="12" md="6">

                    <x-core::legacy.panel id="panel-recent-quotes" flush>
                        <x-slot:heading>
                            <b><x-core::legacy.icon name="history" class="fa-margin" /> {{ trans('ip.recent_quotes') }}</b>
                        </x-slot:heading>

                        @if (view()->exists($quoteTable))
                            @include($quoteTable, ['records' => $quotes, 'embedded' => true])
                            @if ($href = $this->resourceUrl($quoteResource))
                                <div class="view-all border-t border-[#ddd] p-[5px] text-right text-[85%]"><a href="{{ $href }}">{{ trans('ip.view_all') }}</a></div>
                            @endif
                        @else
                            @include('core::filament.company.pages.partials.dashboard-recent-quotes')
                        @endif
                    </x-core::legacy.panel>

                </x-core::legacy.col>
            @endif
            @if ($canInvoices)
                <x-core::legacy.col xs="12" md="6">

                    <x-core::legacy.panel id="panel-recent-invoices" flush>
                        <x-slot:heading>
                            <b><x-core::legacy.icon name="history" class="fa-margin" /> {{ trans('ip.recent_invoices') }}</b>
                        </x-slot:heading>

                        @if (view()->exists($invoiceTable))
                            @include($invoiceTable, ['records' => $invoices, 'embedded' => true])
                            @if ($href = $this->resourceUrl($invoiceResource))
                                <div class="view-all border-t border-[#ddd] p-[5px] text-right text-[85%]"><a href="{{ $href }}">{{ trans('ip.view_all') }}</a></div>
                            @endif
                        @else
                            @include('core::filament.company.pages.partials.dashboard-recent-invoices')
                        @endif
                    </x-core::legacy.panel>

                </x-core::legacy.col>
            @endif
        </x-core::legacy.row>

        @if ($canProjects || $canTasks)
            <x-core::legacy.row>
                @if ($canProjects)
                    <x-core::legacy.col xs="12" md="6">

                        <x-core::legacy.panel id="panel-projects" flush>
                            <x-slot:heading>
                                <b><x-core::legacy.icon name="list" class="fa-margin" /> {{ trans('ip.projects') }}</b>
                            </x-slot:heading>

                            <x-core::legacy.table hover striped condensed no-margin>
                                <thead>
                                <tr>
                                    <th>{{ trans('ip.project_name') }}</th>
                                    <th>{{ trans('ip.client_name') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($projects as $project)
                                    <tr data-project-id="{{ $project->getKey() }}">
                                        <td>
                                            @if ($href = $this->resourceUrl($projectResource, 'view', ['record' => $project]) ?? $this->resourceUrl($projectResource, 'edit', ['record' => $project]))
                                                <a href="{{ $href }}">{{ $project->project_name }}</a>
                                            @else
                                                {{ $project->project_name }}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($project->customer)
                                                @if ($href = $this->resourceUrl(RelationResource::class, 'view', ['record' => $project->customer]))
                                                    <a href="{{ $href }}">{{ $project->customer->company_name }}</a>
                                                @else
                                                    {{ $project->customer->company_name }}
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="6" class="text-right small text-[85%]">
                                        @if ($href = $this->resourceUrl($projectResource))
                                            <a href="{{ $href }}">{{ trans('ip.view_all') }}</a>
                                        @endif
                                    </td>
                                </tr>
                                </tbody>
                            </x-core::legacy.table>
                        </x-core::legacy.panel>

                    </x-core::legacy.col>
                @endif
                @if ($canTasks)
                    <x-core::legacy.col xs="12" md="6">

                        <x-core::legacy.panel id="panel-tasks" flush>
                            <x-slot:heading>
                                <b><x-core::legacy.icon name="check-square-o" class="fa-margin" /> {{ trans('ip.tasks') }}</b>
                            </x-slot:heading>

                            <x-core::legacy.table hover striped condensed no-margin>
                                <thead>
                                <tr>
                                    <th>{{ trans('ip.status') }}</th>
                                    <th>{{ trans('ip.task_name') }}</th>
                                    <th>{{ trans('ip.task_finish_date') }}</th>
                                    <th>{{ trans('ip.project') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($tasks as $task)
                                    @php
                                        $taskStatus = LegacyFormat::enumValue($task->task_status);
                                        $taskLabelStatus = ['not_started' => 'draft', 'open' => 'draft', 'in_progress' => 'viewed', 'completed' => 'sent', 'paid' => 'paid', 'cancelled' => 'canceled'][$taskStatus] ?? 'default';
                                        $taskOverdue = $task->due_at && $task->due_at->isPast() && ! in_array($taskStatus, ['completed', 'paid', 'cancelled'], true);
                                    @endphp
                                    <tr data-task-id="{{ $task->getKey() }}">
                                        <td>
                                            <x-core::legacy.label :status="$taskLabelStatus">{{ LegacyFormat::enumLabel($task->task_status) }}</x-core::legacy.label>
                                        </td>
                                        <td>
                                            @if ($href = $this->resourceUrl($taskResource, 'edit', ['record' => $task]))
                                                <a href="{{ $href }}">{{ $task->task_name }}</a>
                                            @else
                                                {{ $task->task_name }}
                                            @endif
                                        </td>
                                        <td>
                                            <span @class(['font-overdue font-bold text-[#B94A48]' => $taskOverdue])>{{ LegacyFormat::date($task->due_at) }}</span>
                                        </td>
                                        <td>
                                            @if ($task->project)
                                                @if ($href = $this->resourceUrl($projectResource, 'view', ['record' => $task->project]) ?? $this->resourceUrl($projectResource, 'edit', ['record' => $task->project]))
                                                    <a href="{{ $href }}">{{ $task->project->project_name }}</a>
                                                @else
                                                    {{ $task->project->project_name }}
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="6" class="text-right small text-[85%]">
                                        @if ($href = $this->resourceUrl($taskResource))
                                            <a href="{{ $href }}">{{ trans('ip.view_all') }}</a>
                                        @endif
                                    </td>
                                </tr>
                                </tbody>
                            </x-core::legacy.table>
                        </x-core::legacy.panel>

                    </x-core::legacy.col>
                @endif
            </x-core::legacy.row>
        @endif

    </x-core::legacy.content>
</x-core::legacy.page>
