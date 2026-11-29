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
#[\PHPUnit\Framework\Attributes\CoversClass(\Ergebnis\Rector\Config\PhpVersion\Major::class)]
final class MajorTest extends Framework\TestCase
{
    #[\PHPUnit\Framework\Attributes\DataProviderExternal(\Ergebnis\DataProvider\IntProvider::class, 'lessThanZero')]
    public function testFromIntRejectsInvalidValue(int $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf(
            'Value needs to be greater than or equal to 0, but %d is not.',
            $value,
        ));

        Config\PhpVersion\Major::fromInt($value);
    }

    #[\PHPUnit\Framework\Attributes\DataProviderExternal(\Ergebnis\DataProvider\IntProvider::class, 'greaterThanZero')]
    #[\PHPUnit\Framework\Attributes\DataProviderExternal(\Ergebnis\DataProvider\IntProvider::class, 'zero')]
    public function testFromIntReturnsMajor(int $value): void
    {
        $major = Config\PhpVersion\Major::fromInt($value);

        self::assertSame($value, $major->toInt());
    }
}
