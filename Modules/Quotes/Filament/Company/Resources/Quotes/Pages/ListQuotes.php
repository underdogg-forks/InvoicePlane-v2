<?php

namespace Modules\Quotes\Filament\Company\Resources\Quotes\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Modules\Core\Filament\Concerns\HasLegacyLayout;
use Modules\Quotes\Enums\QuoteStatus;
use Modules\Quotes\Filament\Company\Resources\Quotes\QuoteResource;

/**
 * v1 quotes/index: headerbar with "New", pager and the status switch
 * (All / Draft / Sent / Viewed / Approved / Rejected / …) above the striped quote table.
 */
class ListQuotes extends ListRecords
{
    use HasLegacyLayout;

    protected static string $resource = QuoteResource::class;

    protected string $view = 'quotes::filament.company.resources.quotes.pages.list-quotes';

    /**
     * v1 "quotes/status/{all|draft|sent|viewed|approved|rejected|canceled}" as Filament list
     * tabs, mapped onto v2's QuoteStatus enum. v1 "canceled" has no v2 status; v2's
     * "converted" (quote turned into an invoice) takes its place at the end of the switch.
     *
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make(trans('ip.all'))];

        foreach (QuoteStatus::cases() as $status) {
            $tabs[$status->value] = Tab::make($status->label())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('quote_status', $status->value));
        }

        return $tabs;
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return 'all';
    }

    /**
     * The v1 headerbar "New" button links straight to the create page; no modal create action.
     *
     * @return array<\Filament\Actions\Action>
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
