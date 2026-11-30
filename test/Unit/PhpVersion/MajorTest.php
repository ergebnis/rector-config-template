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
use Ergebnis\Rector\Config\PhpVersion;
use PHPUnit\Framework;

/**
 * @no-named-arguments
 */
#[Framework\Attributes\CoversClass(PhpVersion\Major::class)]
final class MajorTest extends Framework\TestCase
{
    #[Framework\Attributes\DataProviderExternal(\Ergebnis\DataProvider\IntProvider::class, 'lessThanZero')]
    public function testFromIntRejectsInvalidValue(int $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf(
            'Value needs to be greater than or equal to 0, but %d is not.',
            $value,
        ));

        PhpVersion\Major::fromInt($value);
    }

    #[Framework\Attributes\DataProviderExternal(\Ergebnis\DataProvider\IntProvider::class, 'greaterThanZero')]
    #[Framework\Attributes\DataProviderExternal(\Ergebnis\DataProvider\IntProvider::class, 'zero')]
    public function testFromIntReturnsMajor(int $value): void
    {
        $major = PhpVersion\Major::fromInt($value);

        self::assertSame($value, $major->toInt());
    }
}
