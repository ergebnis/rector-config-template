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
use Rector\Configuration;

#[\PHPUnit\Framework\Attributes\CoversClass(\Ergebnis\Rector\Config\Factory::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\PhpVersion::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\PhpVersion\Major::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\PhpVersion\Minor::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\PhpVersion\Patch::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\Rules::class)]
#[\PHPUnit\Framework\Attributes\UsesClass(\Ergebnis\Rector\Config\RuleSet::class)]
final class FactoryTest extends Framework\TestCase
{
    protected function setUp(): void
    {
        Configuration\Parameter\SimpleParameterProvider::setParameter(Configuration\Option::REGISTERED_RECTOR_RULES, []);
        Configuration\Parameter\SimpleParameterProvider::setParameter(Configuration\Option::RULE_CONFIGURATIONS, []);
    }

    public function testFromRuleSetThrowsRuntimeExceptionWhenCurrentPhpVersionIsLessThanTargetPhpVersion(): void
    {
        $phpVersion = Config\PhpVersion::create(
            Config\PhpVersion\Major::fromInt(\PHP_MAJOR_VERSION + 1),
            Config\PhpVersion\Minor::fromInt(0),
            Config\PhpVersion\Patch::fromInt(0),
        );

        $ruleSet = Config\RuleSet::create(
            $phpVersion,
            Config\Rules::empty(),
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(\sprintf(
            'Current PHP version "%s" is less than targeted PHP version "%s".',
            Config\PhpVersion::current()->toString(),
            $phpVersion->toString(),
        ));

        Config\Factory::fromRuleSet($ruleSet);
    }

    public function testFromRuleSetReturnsRectorConfigBuilderWhenCurrentPhpVersionIsEqualToOrGreaterThanTargetPhpVersion(): void
    {
        $phpVersion = Config\PhpVersion::current();

        $configuration = [
            'inline_public' => true,
        ];

        $ruleSet = Config\RuleSet::create(
            $phpVersion,
            Config\Rules::fromArray([
                Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => $configuration,
                Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => false,
                Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
            ]),
        );

        $rectorConfigBuilder = Config\Factory::fromRuleSet($ruleSet);

        $rectorConfigBuilder(new \Rector\Config\RectorConfig());

        $expectedRegisteredRules = [
            Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class,
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class,
        ];

        self::assertEqualsCanonicalizing($expectedRegisteredRules, Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::REGISTERED_RECTOR_RULES));

        $expectedRuleConfigurations = [
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => $configuration,
        ];

        self::assertSame($expectedRuleConfigurations, Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::RULE_CONFIGURATIONS));
        self::assertSame($phpVersion->toInt(), Configuration\Parameter\SimpleParameterProvider::provideIntParameter(Configuration\Option::PHP_VERSION_FEATURES));
    }

    public function testFromRuleSetReturnsRectorConfigBuilderWhenRuleSetEnablesOnlyRulesWithoutConfiguration(): void
    {
        $ruleSet = Config\RuleSet::create(
            Config\PhpVersion::current(),
            Config\Rules::fromArray([
                Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
            ]),
        );

        $rectorConfigBuilder = Config\Factory::fromRuleSet($ruleSet);

        $rectorConfigBuilder(new \Rector\Config\RectorConfig());

        $expectedRegisteredRules = [
            Rector\Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class,
        ];

        self::assertSame($expectedRegisteredRules, Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::REGISTERED_RECTOR_RULES));
        self::assertSame([], Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::RULE_CONFIGURATIONS));
    }

    public function testFromRuleSetReturnsRectorConfigBuilderWhenRuleSetEnablesOnlyRulesWithConfiguration(): void
    {
        $configuration = [
            'inline_public' => false,
        ];

        $ruleSet = Config\RuleSet::create(
            Config\PhpVersion::current(),
            Config\Rules::fromArray([
                Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => $configuration,
            ]),
        );

        $rectorConfigBuilder = Config\Factory::fromRuleSet($ruleSet);

        $rectorConfigBuilder(new \Rector\Config\RectorConfig());

        $expectedRegisteredRules = [
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class,
        ];

        self::assertSame($expectedRegisteredRules, Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::REGISTERED_RECTOR_RULES));

        $expectedRuleConfigurations = [
            Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => $configuration,
        ];

        self::assertSame($expectedRuleConfigurations, Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::RULE_CONFIGURATIONS));
    }
}
