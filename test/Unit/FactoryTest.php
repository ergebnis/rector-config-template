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
use Ergebnis\Rector\Config\RuleSet;
use Ergebnis\Rector\Config\Rules;
use Ergebnis\Rector\Config\PhpVersion;
use Ergebnis\Rector\Config\Factory;
use Rector;
use Rector\Visibility;
use Rector\TypeDeclaration;
use PHPUnit\Framework;
use Rector\Config;
use Rector\Configuration;

#[Framework\Attributes\CoversClass(Factory::class)]
#[Framework\Attributes\UsesClass(PhpVersion::class)]
#[Framework\Attributes\UsesClass(PhpVersion\Major::class)]
#[Framework\Attributes\UsesClass(PhpVersion\Minor::class)]
#[Framework\Attributes\UsesClass(PhpVersion\Patch::class)]
#[Framework\Attributes\UsesClass(Rules::class)]
#[Framework\Attributes\UsesClass(RuleSet::class)]
final class FactoryTest extends Framework\TestCase
{
    protected function setUp(): void
    {
        Configuration\Parameter\SimpleParameterProvider::setParameter(Configuration\Option::REGISTERED_RECTOR_RULES, []);
        Configuration\Parameter\SimpleParameterProvider::setParameter(Configuration\Option::RULE_CONFIGURATIONS, []);
    }

    public function testFromRuleSetThrowsRuntimeExceptionWhenCurrentPhpVersionIsLessThanTargetPhpVersion(): void
    {
        $phpVersion = PhpVersion::create(
            PhpVersion\Major::fromInt(\PHP_MAJOR_VERSION + 1),
            PhpVersion\Minor::fromInt(0),
            PhpVersion\Patch::fromInt(0),
        );

        $ruleSet = RuleSet::create(
            $phpVersion,
            Rules::empty(),
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(\sprintf(
            'Current PHP version "%s" is less than targeted PHP version "%s".',
            PhpVersion::current()->toString(),
            $phpVersion->toString(),
        ));

        Factory::fromRuleSet($ruleSet);
    }

    public function testFromRuleSetReturnsRectorConfigBuilderWhenCurrentPhpVersionIsEqualToOrGreaterThanTargetPhpVersion(): void
    {
        $phpVersion = PhpVersion::current();

        $configuration = [
            'inline_public' => true,
        ];

        $ruleSet = RuleSet::create(
            $phpVersion,
            Rules::fromArray([
                TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => $configuration,
                TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => false,
                Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
            ]),
        );

        $rectorConfigBuilder = Factory::fromRuleSet($ruleSet);

        $rectorConfigBuilder(new Config\RectorConfig());

        $expectedRegisteredRules = [
            Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class,
            TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class,
        ];

        self::assertEqualsCanonicalizing($expectedRegisteredRules, Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::REGISTERED_RECTOR_RULES));

        $expectedRuleConfigurations = [
            TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => $configuration,
        ];

        self::assertSame($expectedRuleConfigurations, Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::RULE_CONFIGURATIONS));
        self::assertSame($phpVersion->toInt(), Configuration\Parameter\SimpleParameterProvider::provideIntParameter(Configuration\Option::PHP_VERSION_FEATURES));
    }

    public function testFromRuleSetReturnsRectorConfigBuilderWhenRuleSetEnablesOnlyRulesWithoutConfiguration(): void
    {
        $ruleSet = RuleSet::create(
            PhpVersion::current(),
            Rules::fromArray([
                Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class => true,
            ]),
        );

        $rectorConfigBuilder = Factory::fromRuleSet($ruleSet);

        $rectorConfigBuilder(new Config\RectorConfig());

        $expectedRegisteredRules = [
            Visibility\Rector\ClassMethod\ExplicitPublicClassMethodRector::class,
        ];

        self::assertSame($expectedRegisteredRules, Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::REGISTERED_RECTOR_RULES));
        self::assertSame([], Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::RULE_CONFIGURATIONS));
    }

    public function testFromRuleSetReturnsRectorConfigBuilderWhenRuleSetEnablesOnlyRulesWithConfiguration(): void
    {
        $configuration = [
            'inline_public' => false,
        ];

        $ruleSet = RuleSet::create(
            PhpVersion::current(),
            Rules::fromArray([
                TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => $configuration,
            ]),
        );

        $rectorConfigBuilder = Factory::fromRuleSet($ruleSet);

        $rectorConfigBuilder(new Config\RectorConfig());

        $expectedRegisteredRules = [
            TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class,
        ];

        self::assertSame($expectedRegisteredRules, Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::REGISTERED_RECTOR_RULES));

        $expectedRuleConfigurations = [
            TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class => $configuration,
        ];

        self::assertSame($expectedRuleConfigurations, Configuration\Parameter\SimpleParameterProvider::provideArrayParameter(Configuration\Option::RULE_CONFIGURATIONS));
    }
}
