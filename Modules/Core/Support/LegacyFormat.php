<?php

namespace Modules\Core\Support;

use BackedEnum;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Modules\Core\Contracts\LabeledEnum;
use Throwable;

/**
 * v1 view helpers (format_currency(), format_date(), format_amount(), …) for the
 * ported legacy Blade views.
 */
class LegacyFormat
{
    /**
     * v1 format_currency(): symbol + thousands separator + 2 decimals.
     */
    public static function currency(mixed $amount, ?string $currencyCode = null): string
    {
        $symbol = match (mb_strtoupper((string) ($currencyCode ?: config('ip.currency_code', 'USD')))) {
            'EUR'   => '€',
            'GBP'   => '£',
            'USD'   => '$',
            default => '',
        };

        $amount   = (float) $amount;
        $negative = $amount < 0 ? '-' : '';

        return $negative . $symbol . number_format(abs($amount), 2, '.', ',');
    }

    /**
     * v1 format_amount(): plain number, 2 decimals.
     */
    public static function amount(mixed $amount, int $decimals = 2): string
    {
        return number_format((float) $amount, $decimals, '.', ',');
    }

    /**
     * v1 format_date(): the user's date format (v1 default m/d/Y).
     */
    public static function date(mixed $date): string
    {
        if (blank($date)) {
            return '';
        }

        try {
            $date = $date instanceof CarbonInterface ? $date : Carbon::parse($date);
        } catch (Throwable) {
            return (string) $date;
        }

        return $date->format((string) config('ip.legacy_date_format', 'm/d/Y'));
    }

    /**
     * Human label of an enum-cast attribute (or the raw value when it is not an enum).
     */
    public static function enumLabel(mixed $value): string
    {
        if ($value instanceof LabeledEnum) {
            return $value->label();
        }

        if ($value instanceof BackedEnum) {
            return (string) $value->value;
        }

        return (string) ($value ?? '');
    }

    /**
     * Backing value of an enum-cast attribute — used as the v1 status CSS class (".label.draft").
     */
    public static function enumValue(mixed $value): string
    {
        return $value instanceof BackedEnum ? (string) $value->value : (string) ($value ?? '');
    }
}
