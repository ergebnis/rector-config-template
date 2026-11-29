<?php

declare(strict_types=1);

/**
 * Copyright (c) 2023-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/rector-config-template
 */

namespace Ergebnis\Rector\Config\Test\Unit\PhpVersion;

use Ergebnis\DataProvider;
use Ergebnis\Rector\Config;
use PHPUnit\Framework;

/**
 * @no-named-arguments
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\Ergebnis\Rector\Config\PhpVersion\Minor::class)]
final class MinorTest extends Framework\TestCase
{
    use Config\Test\Util\Helper;

    #[\PHPUnit\Framework\Attributes\DataProviderExternal(\Ergebnis\DataProvider\IntProvider::class, 'lessThanZero')]
    public function testFromIntRejectsValueLessThanZero(int $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf(
            'Value needs to be greater than or equal to 0, but %d is not.',
            $value,
        ));

        Config\PhpVersion\Minor::fromInt($value);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('provideValueGreaterThanNinetyNine')]
    public function testFromIntRejectsValueGreaterThanNinetyNine(int $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf(
            'Value needs to be less than or equal to 99, but %d is not.',
            $value,
        ));

        Config\PhpVersion\Minor::fromInt($value);
    }

    /**
     * @return \Generator<string, array{0: int}>
     */
    public static function provideValueGreaterThanNinetyNine(): iterable
    {
        $values = [
            'int-greater-than-one-hundred' => self::faker()->numberBetween(101, 999),
            'int-one-hundred' => 100,
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('provideValidValue')]
    public function testFromIntReturnsMinor(int $value): void
    {
        $minor = Config\PhpVersion\Minor::fromInt($value);

        self::assertSame($value, $minor->toInt());
    }

    /**
     * @return \Generator<string, array{0: int}>
     */
    public static function provideValidValue(): iterable
    {
        $values = [
            'int-greater-than-one-less-than-ninetynine' => self::faker()->numberBetween(1, 99),
            'int-ninetynine' => 99,
            'int-one' => 1,
            'int-zero' => 0,
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }
}
