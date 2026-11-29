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

use Ergebnis\Rector\Config;
use Rector;
use PHPUnit\Framework;

#[\PHPUnit\Framework\Attributes\CoversClass(\Ergebnis\Rector\Config\Rules::class)]
final class RulesTest extends Framework\TestCase
{
    public function testEmptyReturnsRules(): void
    {
        $rules = Config\Rules::empty();

        self::assertSame([], $rules->toArray());
    }

    public function testFromArrayReturnsRules(): void
    {
        $value = [
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => [
                'inline_public' => false,
            ],
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => false,
            Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
        ];

        $rules = Config\Rules::fromArray($value);

        self::assertSame($value, $rules->toArray());
    }
}
