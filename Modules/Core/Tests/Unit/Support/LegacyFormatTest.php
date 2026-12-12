<?php

namespace Modules\Core\Tests\Unit\Support;

use Illuminate\Support\Carbon;
use Modules\Clients\Enums\RelationStatus;
use Modules\Core\Support\LegacyFormat;
use Modules\Core\Tests\AbstractTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(LegacyFormat::class)]
class LegacyFormatTest extends AbstractTestCase
{
    /**
     * @return array<string, array{mixed, ?string, string}>
     */
    public static function currencyProvider(): array
    {
        return [
            'euro with thousands separator'  => [1299.55, 'EUR', '€1,299.55'],
            'dollar rounds to two decimals'  => ['19.999', 'usd', '$20.00'],
            'pound'                          => [5, 'GBP', '£5.00'],
            'negative keeps sign in front'   => [-12.5, 'EUR', '-€12.50'],
            'unknown currency has no symbol' => [7, 'XYZ', '7.00'],
            'null amount is zero'            => [null, 'EUR', '€0.00'],
        ];
    }

    #[Test]
    #[DataProvider('currencyProvider')]
    public function it_formats_money_like_the_v1_format_currency_helper(mixed $amount, ?string $code, string $expected): void
    {
        /* Act */
        $formatted = LegacyFormat::currency($amount, $code);

        /* Assert */
        $this->assertSame($expected, $formatted);
    }

    #[Test]
    public function it_formats_plain_amounts_with_two_decimals(): void
    {
        /* Act & Assert */
        $this->assertSame('1,234.50', LegacyFormat::amount('1234.5'));
        $this->assertSame('0.3333', LegacyFormat::amount(1 / 3, 4));
    }

    #[Test]
    public function it_formats_dates_in_the_v1_default_format_and_tolerates_empty_or_invalid_values(): void
    {
        /* Act & Assert */
        $this->assertSame('01/15/2024', LegacyFormat::date('2024-01-15'));
        $this->assertSame('12/31/2025', LegacyFormat::date(Carbon::parse('2025-12-31 23:59:59')));
        $this->assertSame('', LegacyFormat::date(null));
        $this->assertSame('', LegacyFormat::date(''));
        $this->assertSame('not a date', LegacyFormat::date('not a date'));
    }

    #[Test]
    public function it_reads_label_and_value_from_enum_cast_attributes(): void
    {
        /* Act & Assert */
        $this->assertSame(RelationStatus::ACTIVE->label(), LegacyFormat::enumLabel(RelationStatus::ACTIVE));
        $this->assertSame('active', LegacyFormat::enumValue(RelationStatus::ACTIVE));
        $this->assertSame('draft', LegacyFormat::enumLabel('draft'));
        $this->assertSame('draft', LegacyFormat::enumValue('draft'));
        $this->assertSame('', LegacyFormat::enumLabel(null));
        $this->assertSame('', LegacyFormat::enumValue(null));
    }
}
