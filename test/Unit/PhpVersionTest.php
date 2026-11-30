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

namespace Ergebnis\Rector\Config\Test\Unit;

use Ergebnis\DataProvider;
use Ergebnis\Rector\Config;
use Ergebnis\Rector\Config\Test;
use Ergebnis\Rector\Config\PhpVersion;
use PHPUnit\Framework;

/**
 * @no-named-arguments
 */
#[Framework\Attributes\CoversClass(PhpVersion::class)]
#[Framework\Attributes\UsesClass(PhpVersion\Major::class)]
#[Framework\Attributes\UsesClass(PhpVersion\Minor::class)]
#[Framework\Attributes\UsesClass(PhpVersion\Patch::class)]
final class PhpVersionTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testCreateReturnsPhpVersion(): void
    {
        $faker = self::faker();

        $major = PhpVersion\Major::fromInt($faker->numberBetween(0));
        $minor = PhpVersion\Minor::fromInt($faker->numberBetween(0, 99));
        $patch = PhpVersion\Patch::fromInt($faker->numberBetween(0, 99));

        $phpVersion = PhpVersion::create(
            $major,
            $minor,
            $patch,
        );

        self::assertSame($major, $phpVersion->major());
        self::assertSame($minor, $phpVersion->minor());
        self::assertSame($patch, $phpVersion->patch());

        $expected = \sprintf(
            '%d.%d.%d',
            $major->toInt(),
            $minor->toInt(),
            $patch->toInt(),
        );

        self::assertSame($expected, $phpVersion->toString());
    }

    #[Framework\Attributes\DataProviderExternal(\Ergebnis\DataProvider\IntProvider::class, 'lessThanZero')]
    public function testFromIntRejectsInvalidValue(int $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf(
            'Value needs to be greater than or equal to 0, but %d is not.',
            $value,
        ));

        PhpVersion::fromInt($value);
    }

    #[Framework\Attributes\DataProviderExternal(\Ergebnis\DataProvider\IntProvider::class, 'greaterThanZero')]
    #[Framework\Attributes\DataProviderExternal(\Ergebnis\DataProvider\IntProvider::class, 'zero')]
    public function testFromIntReturnsPhpVersion(int $value): void
    {
        $phpVersion = PhpVersion::fromInt($value);

        self::assertSame($value, $phpVersion->toInt());
    }

    public function testCurrentReturnsPhpVersion(): void
    {
        $phpVersion = PhpVersion::current();

        self::assertSame(\PHP_VERSION_ID, $phpVersion->toInt());
    }

    public function testIsLessThanReturnsFalseWhenValueIsGreater(): void
    {
        $one = PhpVersion::fromInt(\PHP_VERSION_ID + 1);
        $two = PhpVersion::fromInt(\PHP_VERSION_ID);

        self::assertFalse($one->isLessThan($two));
    }

    public function testIsLessThanReturnsFalseWhenValueIsSame(): void
    {
        $value = \PHP_VERSION_ID;

        $one = PhpVersion::fromInt($value);
        $two = PhpVersion::fromInt($value);

        self::assertFalse($one->isLessThan($two));
    }

    public function testIsLessThanReturnsTrueWhenValueIsLess(): void
    {
        $one = PhpVersion::fromInt(\PHP_VERSION_ID);
        $two = PhpVersion::fromInt(\PHP_VERSION_ID + 1);

        self::assertTrue($one->isLessThan($two));
    }
}
