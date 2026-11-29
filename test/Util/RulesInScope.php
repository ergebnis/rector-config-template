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

namespace Ergebnis\Rector\Config\Test\Util;

use Rector\Configuration;
use Rector\Contract;
use Rector\VersionBonding;

/**
 * Lists the rules that every rule set has to decide.
 */
final class RulesInScope
{
    /**
     * @var list<string>
     */
    private const EXCLUDED_NAMESPACE_PREFIXES = [
        'Rector\\Arguments\\',
        'Rector\\Carbon\\',
        'Rector\\Doctrine\\',
        'Rector\\DowngradePhp',
        'Rector\\Removing\\',
        'Rector\\Renaming\\',
        'Rector\\Symfony\\',
        'Rector\\Transform\\',
    ];

    /**
     * @return list<class-string<Contract\Rector\RectorInterface>>
     */
    public static function all(): array
    {
        /** @var null|list<class-string<Contract\Rector\RectorInterface>> $rules */
        static $rules;

        if (null === $rules) {
            $rules = [];

            $classNames = self::classNamesFromRector();

            foreach ($classNames as $className) {
                if (!self::isInScope($className)) {
                    continue;
                }

                if (!\is_a($className, Contract\Rector\RectorInterface::class, true)) {
                    continue;
                }

                $rules[] = $className;
            }

            \sort($rules);
        }

        return $rules;
    }

    /**
     * @param class-string<Contract\Rector\RectorInterface> $className
     */
    public static function isConfigurable(string $className): bool
    {
        return \is_a(
            $className,
            Contract\Rector\ConfigurableRectorInterface::class,
            true,
        );
    }

    /**
     * @param class-string<Contract\Rector\RectorInterface> $className
     */
    public static function hasMinimumPhpVersion(string $className): bool
    {
        return \is_a(
            $className,
            VersionBonding\Contract\MinPhpVersionInterface::class,
            true,
        );
    }

    /**
     * @param class-string<Contract\Rector\RectorInterface> $className
     *
     * @throws \InvalidArgumentException
     */
    public static function minimumPhpVersion(string $className): int
    {
        $rector = (new \ReflectionClass($className))->newInstanceWithoutConstructor();

        if (!$rector instanceof VersionBonding\Contract\MinPhpVersionInterface) {
            throw new \InvalidArgumentException(\sprintf(
                'Rule "%s" does not declare a minimum PHP version.',
                $className,
            ));
        }

        return $rector->provideMinPhpVersion();
    }

    public static function hasMinimumPhpUnitVersion(string $className): bool
    {
        return 1 === \preg_match('/^Rector\\\\PHPUnit\\\\PHPUnit\\d+0\\\\/', $className)
            || 0 === \mb_strpos($className, 'Rector\\PHPUnit\\AnnotationsToAttributes\\');
    }

    /**
     * Returns the version of phpunit/phpunit that a rule for upgrading phpunit/phpunit or for using attributes requires.
     *
     * @throws \InvalidArgumentException
     */
    public static function minimumPhpUnitVersion(string $className): string
    {
        if (1 === \preg_match('/^Rector\\\\PHPUnit\\\\PHPUnit(?P<major>\\d+)0\\\\/', $className, $matches)) {
            return \sprintf(
                '%d.0',
                $matches['major'],
            );
        }

        if (self::hasMinimumPhpUnitVersion($className)) {
            return '10.0';
        }

        throw new \InvalidArgumentException(\sprintf(
            'Rule "%s" does not require a version of phpunit/phpunit.',
            $className,
        ));
    }

    /**
     * @return list<string>
     */
    private static function classNamesFromRector(): array
    {
        /** @var array<string, string> $classMap */
        $classMap = require __DIR__ . '/../../vendor/rector/rector/vendor/composer/autoload_classmap.php';

        return \array_values(\array_filter(\array_keys($classMap), static function (string $className): bool {
            return 0 === \mb_strpos($className, 'Rector\\')
                && 'Rector' === \mb_substr($className, -6);
        }));
    }


    private static function isInScope(string $className): bool
    {
        foreach (self::EXCLUDED_NAMESPACE_PREFIXES as $excludedNamespacePrefix) {
            if (0 === \mb_strpos($className, $excludedNamespacePrefix)) {
                return false;
            }
        }

        if (!\class_exists($className)) {
            return false;
        }

        $reflectionClass = new \ReflectionClass($className);

        if ($reflectionClass->isAbstract()) {
            return false;
        }

        if (!$reflectionClass->implementsInterface(Contract\Rector\RectorInterface::class)) {
            return false;
        }

        if ($reflectionClass->implementsInterface(Configuration\Deprecation\Contract\DeprecatedInterface::class)) {
            return false;
        }

        $docComment = $reflectionClass->getDocComment();

        return !\is_string($docComment) || false === \mb_strpos($docComment, '@deprecated');
    }
}
