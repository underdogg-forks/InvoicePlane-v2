{{--
    Shared body of the admin index pages (v1 index.php pattern: "#headerbar" + "#content.table-content").
    $title: headerbar title; $table: view name of the resource's v1 table partial.
--}}
<x-core::legacy.page>
    @include('core::filament.admin.partials.index-headerbar', ['title' => $title])

    <x-core::legacy.content table>

        <x-core::legacy.alerts />

        <div id="filter_results" class="min-h-[300px]">
            @include($table, ['records' => $this->getTableRecords()])
        </div>

    </x-core::legacy.content>
</x-core::legacy.page>
