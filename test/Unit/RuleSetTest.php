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

#[\PHPUnit\Framework\Attributes\CoversClass(\Ergebnis\Rector\Config\RuleSet::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\Exception\InvalidRuleConfiguration::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\PhpVersion::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\PhpVersion\Major::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\PhpVersion\Minor::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\PhpVersion\Patch::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\Rules::class)]
final class RuleSetTest extends Framework\TestCase
{
    use Config\Test\Util\Helper;

    public function testCreateReturnsRuleSet(): void
    {
        $phpVersion = self::phpVersion();

        $rules = Config\Rules::fromArray([
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => false,
            Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
        ]);

        $ruleSet = Config\RuleSet::create(
            $phpVersion,
            $rules,
        );

        self::assertSame($phpVersion, $ruleSet->phpVersion());
        self::assertSame($rules, $ruleSet->rules());
    }

    public function testWithRulesThrowsInvalidRuleConfigurationWhenClassIsNotRectorRule(): void
    {
        $ruleSet = Config\RuleSet::create(
            self::phpVersion(),
            Config\Rules::fromArray([
                Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
            ]),
        );

        $this->expectException(Config\Exception\InvalidRuleConfiguration::class);

        $ruleSet->withRules(Config\Rules::fromArray([
            self::class => true,
        ]));
    }

    public function testWithRulesThrowsInvalidRuleConfigurationWhenConfigurationIsNotBoolOrArray(): void
    {
        $ruleSet = Config\RuleSet::create(
            self::phpVersion(),
            Config\Rules::fromArray([
                Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
            ]),
        );

        $this->expectException(Config\Exception\InvalidRuleConfiguration::class);

        $ruleSet->withRules(Config\Rules::fromArray([
            Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => 'yes',
        ]));
    }

    public function testWithRulesThrowsInvalidRuleConfigurationWhenConfigurationIsTrueForRuleThatIsConfigurable(): void
    {
        $ruleSet = Config\RuleSet::create(
            self::phpVersion(),
            Config\Rules::fromArray([
                Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => false,
            ]),
        );

        $this->expectException(Config\Exception\InvalidRuleConfiguration::class);

        $ruleSet->withRules(Config\Rules::fromArray([
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => true,
        ]));
    }

    public function testWithRulesThrowsInvalidRuleConfigurationWhenConfigurationIsArrayForRuleThatIsNotConfigurable(): void
    {
        $ruleSet = Config\RuleSet::create(
            self::phpVersion(),
            Config\Rules::fromArray([
                Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => false,
            ]),
        );

        $this->expectException(Config\Exception\InvalidRuleConfiguration::class);

        $ruleSet->withRules(Config\Rules::fromArray([
            Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => [
                'foo' => 'bar',
            ],
        ]));
    }

    public function testWithRulesReturnsRuleSetWithAddedRulesWhenRulesAreNotListed(): void
    {
        $rules = Config\Rules::fromArray([
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => [
                'inline_public' => true,
            ],
        ]);

        $ruleSet = Config\RuleSet::create(
            self::phpVersion(),
            $rules,
        );

        $mutated = $ruleSet->withRules(Config\Rules::fromArray([
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => true,
            Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => false,
        ]));

        self::assertNotSame($ruleSet, $mutated);
        self::assertSame($rules, $ruleSet->rules());
        self::assertSame($ruleSet->phpVersion(), $mutated->phpVersion());

        $expected = [
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => [
                'inline_public' => true,
            ],
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => true,
            Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => false,
        ];

        self::assertSame($expected, $mutated->rules()->toArray());
    }

    public function testWithRulesReturnsRuleSetWithReplacedRulesWhenRulesAreListed(): void
    {
        $rules = Config\Rules::fromArray([
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => [
                'inline_public' => false,
            ],
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => true,
            Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => false,
        ]);

        $ruleSet = Config\RuleSet::create(
            self::phpVersion(),
            $rules,
        );

        $mutated = $ruleSet->withRules(Config\Rules::fromArray([
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => [
                'inline_public' => true,
            ],
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => false,
            Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
        ]));

        self::assertNotSame($ruleSet, $mutated);
        self::assertSame($rules, $ruleSet->rules());
        self::assertSame($ruleSet->phpVersion(), $mutated->phpVersion());

        $expected = [
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => [
                'inline_public' => true,
            ],
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => false,
            Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
        ];

        self::assertSame($expected, $mutated->rules()->toArray());
    }

    private static function phpVersion(): Config\PhpVersion
    {
        $faker = self::faker();

        return Config\PhpVersion::create(
            Config\PhpVersion\Major::fromInt($faker->numberBetween(5, 8)),
            Config\PhpVersion\Minor::fromInt($faker->numberBetween(0, 4)),
            Config\PhpVersion\Patch::fromInt($faker->numberBetween(0, 99)),
        );
    }
}
