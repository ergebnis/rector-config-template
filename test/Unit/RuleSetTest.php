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
use Ergebnis\Rector\Config\Test;
use Ergebnis\Rector\Config\Rules;
use Ergebnis\Rector\Config\PhpVersion;
use Ergebnis\Rector\Config\Exception;
use Ergebnis\Rector\Config\RuleSet;
use Rector;
use Rector\Visibility;
use Rector\TypeDeclaration;
use PHPUnit\Framework;

#[Framework\Attributes\CoversClass(RuleSet::class)]
#[Framework\Attributes\UsesClass(Exception\InvalidRuleConfiguration::class)]
#[Framework\Attributes\UsesClass(PhpVersion::class)]
#[Framework\Attributes\UsesClass(PhpVersion\Major::class)]
#[Framework\Attributes\UsesClass(PhpVersion\Minor::class)]
#[Framework\Attributes\UsesClass(PhpVersion\Patch::class)]
#[Framework\Attributes\UsesClass(Rules::class)]
final class RuleSetTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testCreateReturnsRuleSet(): void
    {
        $phpVersion = self::phpVersion();

        $rules = Rules::fromArray([
            TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => false,
            Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
        ]);

        $ruleSet = RuleSet::create(
            $phpVersion,
            $rules,
        );

        self::assertSame($phpVersion, $ruleSet->phpVersion());
        self::assertSame($rules, $ruleSet->rules());
    }

    public function testWithRulesThrowsInvalidRuleConfigurationWhenClassIsNotRectorRule(): void
    {
        $ruleSet = RuleSet::create(
            self::phpVersion(),
            Rules::fromArray([
                Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
            ]),
        );

        $this->expectException(Exception\InvalidRuleConfiguration::class);

        $ruleSet->withRules(Rules::fromArray([
            self::class => true,
        ]));
    }

    public function testWithRulesThrowsInvalidRuleConfigurationWhenConfigurationIsNotBoolOrArray(): void
    {
        $ruleSet = RuleSet::create(
            self::phpVersion(),
            Rules::fromArray([
                Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
            ]),
        );

        $this->expectException(Exception\InvalidRuleConfiguration::class);

        $ruleSet->withRules(Rules::fromArray([
            Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => 'yes',
        ]));
    }

    public function testWithRulesThrowsInvalidRuleConfigurationWhenConfigurationIsTrueForRuleThatIsConfigurable(): void
    {
        $ruleSet = RuleSet::create(
            self::phpVersion(),
            Rules::fromArray([
                TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => false,
            ]),
        );

        $this->expectException(Exception\InvalidRuleConfiguration::class);

        $ruleSet->withRules(Rules::fromArray([
            TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => true,
        ]));
    }

    public function testWithRulesThrowsInvalidRuleConfigurationWhenConfigurationIsArrayForRuleThatIsNotConfigurable(): void
    {
        $ruleSet = RuleSet::create(
            self::phpVersion(),
            Rules::fromArray([
                Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => false,
            ]),
        );

        $this->expectException(Exception\InvalidRuleConfiguration::class);

        $ruleSet->withRules(Rules::fromArray([
            Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => [
                'foo' => 'bar',
            ],
        ]));
    }

    public function testWithRulesReturnsRuleSetWithAddedRulesWhenRulesAreNotListed(): void
    {
        $rules = Rules::fromArray([
            TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => [
                'inline_public' => true,
            ],
        ]);

        $ruleSet = RuleSet::create(
            self::phpVersion(),
            $rules,
        );

        $mutated = $ruleSet->withRules(Rules::fromArray([
            TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => true,
            Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => false,
        ]));

        self::assertNotSame($ruleSet, $mutated);
        self::assertSame($rules, $ruleSet->rules());
        self::assertSame($ruleSet->phpVersion(), $mutated->phpVersion());

        $expected = [
            TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => [
                'inline_public' => true,
            ],
            TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => true,
            Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => false,
        ];

        self::assertSame($expected, $mutated->rules()->toArray());
    }

    public function testWithRulesReturnsRuleSetWithReplacedRulesWhenRulesAreListed(): void
    {
        $rules = Rules::fromArray([
            TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => [
                'inline_public' => false,
            ],
            TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => true,
            Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => false,
        ]);

        $ruleSet = RuleSet::create(
            self::phpVersion(),
            $rules,
        );

        $mutated = $ruleSet->withRules(Rules::fromArray([
            TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => [
                'inline_public' => true,
            ],
            TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => false,
            Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
        ]));

        self::assertNotSame($ruleSet, $mutated);
        self::assertSame($rules, $ruleSet->rules());
        self::assertSame($ruleSet->phpVersion(), $mutated->phpVersion());

        $expected = [
            TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => [
                'inline_public' => true,
            ],
            TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => false,
            Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
        ];

        self::assertSame($expected, $mutated->rules()->toArray());
    }

    private static function phpVersion(): PhpVersion
    {
        $faker = self::faker();

        return PhpVersion::create(
            PhpVersion\Major::fromInt($faker->numberBetween(5, 8)),
            PhpVersion\Minor::fromInt($faker->numberBetween(0, 4)),
            PhpVersion\Patch::fromInt($faker->numberBetween(0, 99)),
        );
    }
}
