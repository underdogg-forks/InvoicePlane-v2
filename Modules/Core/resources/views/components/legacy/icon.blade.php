{{--
    Font Awesome 4 (v1) icon name -> Heroicon (v2) bridge.
    Usage: <x-core::legacy.icon name="plus" /> where `name` is the v1 "fa-*" suffix.
--}}
@props(['name', 'size' => 'w-[14px] h-[14px]'])
@php
    $map = [
        'plus' => 'heroicon-m-plus', 'check' => 'heroicon-m-check', 'times' => 'heroicon-m-x-mark',
        'bars' => 'heroicon-m-bars-3', 'cog' => 'heroicon-m-cog-6-tooth', 'cogs' => 'heroicon-m-cog-8-tooth',
        'eye' => 'heroicon-m-eye', 'edit' => 'heroicon-m-pencil-square', 'trash-o' => 'heroicon-m-trash',
        'trash' => 'heroicon-m-trash', 'file' => 'heroicon-m-document', 'file-text' => 'heroicon-m-document-text',
        'file-text-o' => 'heroicon-o-document-text', 'file-o' => 'heroicon-o-document',
        'users' => 'heroicon-m-users', 'user' => 'heroicon-m-user', 'dashboard' => 'heroicon-m-chart-pie',
        'credit-card' => 'heroicon-m-credit-card', 'money' => 'heroicon-m-banknotes',
        'database' => 'heroicon-m-circle-stack', 'check-square-o' => 'heroicon-o-check-circle',
        'square-o' => 'heroicon-o-stop', 'bar-chart' => 'heroicon-m-chart-bar', 'caret-down' => 'heroicon-m-chevron-down',
        'chevron-down' => 'heroicon-m-chevron-down', 'chevron-up' => 'heroicon-m-chevron-up',
        'question-circle' => 'heroicon-m-question-mark-circle', 'power-off' => 'heroicon-m-power',
        'print' => 'heroicon-m-printer', 'send' => 'heroicon-m-paper-airplane', 'copy' => 'heroicon-m-document-duplicate',
        'download' => 'heroicon-m-arrow-down-tray', 'upload' => 'heroicon-m-arrow-up-tray',
        'refresh' => 'heroicon-m-arrow-path', 'repeat' => 'heroicon-m-arrow-path', 'search' => 'heroicon-m-magnifying-glass',
        'info-circle' => 'heroicon-m-information-circle', 'info' => 'heroicon-m-information-circle',
        'exclamation-circle' => 'heroicon-m-exclamation-circle', 'exclamation-triangle' => 'heroicon-m-exclamation-triangle',
        'warning' => 'heroicon-m-exclamation-triangle', 'ban' => 'heroicon-m-no-symbol',
        'fast-backward' => 'heroicon-m-chevron-double-left', 'backward' => 'heroicon-m-chevron-left',
        'forward' => 'heroicon-m-chevron-right', 'fast-forward' => 'heroicon-m-chevron-double-right',
        'calendar' => 'heroicon-m-calendar-days', 'lock' => 'heroicon-m-lock-closed', 'unlock' => 'heroicon-m-lock-open',
        'read-only' => 'heroicon-m-lock-closed', 'envelope' => 'heroicon-m-envelope', 'link' => 'heroicon-m-link',
        'external-link' => 'heroicon-m-arrow-top-right-on-square', 'arrows' => 'heroicon-m-arrows-pointing-out',
        'minus' => 'heroicon-m-minus', 'list' => 'heroicon-m-list-bullet', 'tasks' => 'heroicon-m-queue-list',
        'check-square' => 'heroicon-m-check-circle', 'paperclip' => 'heroicon-m-paper-clip', 'key' => 'heroicon-m-key',
        'history' => 'heroicon-m-clock', 'clock-o' => 'heroicon-o-clock', 'tag' => 'heroicon-m-tag',
        'building' => 'heroicon-m-building-office-2', 'home' => 'heroicon-m-home', 'save' => 'heroicon-m-check',
        'undo' => 'heroicon-m-arrow-uturn-left', 'arrow-left' => 'heroicon-m-arrow-left', 'arrow-right' => 'heroicon-m-arrow-right',
        'toggle-on' => 'heroicon-m-check-circle', 'toggle-off' => 'heroicon-o-x-circle', 'file-pdf-o' => 'heroicon-o-document-arrow-down',
        'file-code-o' => 'heroicon-o-code-bracket-square', 'code' => 'heroicon-m-code-bracket', 'th-list' => 'heroicon-m-table-cells',
        'shopping-cart' => 'heroicon-m-shopping-cart', 'comment' => 'heroicon-m-chat-bubble-left', 'bell' => 'heroicon-m-bell',
        'sign-in' => 'heroicon-m-arrow-right-end-on-rectangle', 'sign-out' => 'heroicon-m-arrow-right-start-on-rectangle',
        'globe' => 'heroicon-m-globe-alt', 'phone' => 'heroicon-m-phone', 'cube' => 'heroicon-m-cube', 'cubes' => 'heroicon-m-cube',
        'sort' => 'heroicon-m-chevron-up-down', 'filter' => 'heroicon-m-funnel', 'star' => 'heroicon-m-star',
        'thumbs-up' => 'heroicon-m-hand-thumb-up', 'thumbs-down' => 'heroicon-m-hand-thumb-down', 'archive' => 'heroicon-m-archive-box',
        'qrcode' => 'heroicon-m-qr-code', 'language' => 'heroicon-m-language', 'wrench' => 'heroicon-m-wrench',
    ];
    $icon = $map[$name] ?? (str_starts_with($name, 'heroicon-') ? $name : 'heroicon-m-stop');
@endphp
{!! svg($icon, $attributes->class(['fa fa-' . $name . ' inline-block align-[-0.125em] shrink-0', $size])->getAttributes())->toHtml() !!}
