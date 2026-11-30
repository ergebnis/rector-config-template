# rector-config-template

[![Integrate](https://github.com/ergebnis/rector-config-template/actions/workflows/integrate.yaml/badge.svg?branch=main)](https://github.com/ergebnis/rector-config-template/actions/workflows/integrate.yaml)
[![Merge](https://github.com/ergebnis/rector-config-template/actions/workflows/merge.yaml/badge.svg)](https://github.com/ergebnis/rector-config-template/actions/workflows/merge.yaml)
[![Release](https://github.com/ergebnis/rector-config-template/actions/workflows/release.yaml/badge.svg)](https://github.com/ergebnis/rector-config-template/actions/workflows/release.yaml)
[![Renew](https://github.com/ergebnis/rector-config-template/actions/workflows/renew.yaml/badge.svg)](https://github.com/ergebnis/rector-config-template/actions/workflows/renew.yaml)

[![Code Coverage](https://codecov.io/gh/ergebnis/rector-config-template/branch/main/graph/badge.svg)](https://codecov.io/gh/ergebnis/rector-config-template)

[![Latest Stable Version](https://poser.pugx.org/ergebnis/rector-config-template/v/stable)](https://packagist.org/packages/ergebnis/rector-config-template)
[![Total Downloads](https://poser.pugx.org/ergebnis/rector-config-template/downloads)](https://packagist.org/packages/ergebnis/rector-config-template)
[![Monthly Downloads](https://poser.pugx.org/ergebnis/rector-config-template/d/monthly)](https://packagist.org/packages/ergebnis/rector-config-template)

This project provides a [GitHub repository template](https://docs.github.com/en/repositories/creating-and-managing-repositories/creating-a-repository-from-a-template) for a [`composer`](https://getcomposer.org) package with a configuration factory and rule sets for [`rector/rector`](https://github.com/rectorphp/rector).

## Installation

💡 This is a great place for showing how to install the package, see below:

Run

```sh
composer require --dev ergebnis/rector-config-template
```

## Usage

### Configuration

Pick one of the rule sets:

- [`Ergebnis\Rector\Config\RuleSet\Custom`](src/RuleSet/Custom.php)

The rule set lists every rule that `rector/rector` provides, except rules for frameworks and libraries other than `phpunit/phpunit`, downgrade rules, and generic rules that only make sense with a project-specific configuration. It disables each of these rules explicitly and does not include any of the sets that `rector/rector` provides.

:exclamation: `rector/rector` does not run without at least one enabled rule. Enable rules in [`src/RuleSet/Custom.php`](src/RuleSet/Custom.php), or with `withRules()` as shown below.

Create a configuration file `rector.php` in the root of your project:

```php
<?php

declare(strict_types=1);

use Ergebnis\Rector\Config;
use Rector\CodeQuality;

$ruleSet = Config\RuleSet\Custom::create()->withRules(Config\Rules::fromArray([
    CodeQuality\Rector\Assign\CombinedAssignRector::class => true,
]));

return Config\Factory::fromRuleSet($ruleSet)
    ->withCache(__DIR__ . '/.build/rector/')
    ->withPaths([
        __DIR__ . '/src/',
        __DIR__ . '/test/',
    ]);
```

`Config\Factory::fromRuleSet()` returns the `Rector\Configuration\RectorConfigBuilder` of `rector/rector`, so you can continue to configure paths, skips, and sets for frameworks and libraries.

### Git

All configuration examples use the caching feature, and if you want to use it as well, you should add the cache directory to `.gitignore`:

```diff
+ /.build/
 /vendor/
```

### Configuring a rule set that overrides rules

Each rule passed to `withRules()` replaces the entry of the rule set as a whole, or is added when the rule set does not list it:

- `false` disables the rule;
- `true` enables a rule that is not configurable;
- an array enables a configurable rule with exactly this configuration.

Passing a class that does not exist or is not a rule for `rector/rector`, `true` for a configurable rule, an array for a rule that is not configurable, or any value other than `true`, `false`, or an array throws an `Ergebnis\Rector\Config\Exception\InvalidRuleConfiguration` exception.

### Configuring a rule set that skips rules for paths

:bulb: Optionally skip rules for some paths with `withSkip()`:

```diff
 <?php

 declare(strict_types=1);

 use Ergebnis\Rector\Config;
 use Rector\CodeQuality;

 $ruleSet = Config\RuleSet\Custom::create()->withRules(Config\Rules::fromArray([
     CodeQuality\Rector\Assign\CombinedAssignRector::class => true,
 ]));

 return Config\Factory::fromRuleSet($ruleSet)
     ->withCache(__DIR__ . '/.build/rector/')
     ->withPaths([
         __DIR__ . '/src/',
         __DIR__ . '/test/',
-    ]);
+    ])
+    ->withSkip([
+        CodeQuality\Rector\Assign\CombinedAssignRector::class => [
+            __DIR__ . '/test/',
+        ],
+    ]);
```

## Changelog

The maintainers of this project record notable changes to this project in a [changelog](CHANGELOG.md).

## Contributing

The maintainers of this project suggest following the [contribution guide](.github/CONTRIBUTING.md).

## Code of Conduct

The maintainers of this project ask contributors to follow the [code of conduct](.github/CODE_OF_CONDUCT.md).

## General Support Policy

The maintainers of this project provide limited support.

## PHP Version Support Policy

This project currently supports the following PHP versions:

- [PHP 8.1](https://www.php.net/releases/#8.1.0) (has reached its end of life on December 31, 2025)
- [PHP 8.2](https://www.php.net/releases/#8.2.0)
- [PHP 8.3](https://www.php.net/releases/#8.3.0)
- [PHP 8.4](https://www.php.net/releases/#8.4.0)
- [PHP 8.5](https://www.php.net/releases/#8.5.0)
- [PHP 8.6](https://www.php.net/releases/#8.6.0)

The maintainers of this project _may_ allow installation on a PHP version as soon as they become aware of it, but do not support it before its initial release.

The maintainers of this project add support for a PHP version following its initial release and _may_ drop support for a PHP version when it has reached its [end of life](https://www.php.net/supported-versions.php).

## Security Policy

This project has a [security policy](.github/SECURITY.md).

## License

This project uses the [MIT license](LICENSE.md).

## Social

Follow [@localheinz](https://x.com/intent/follow?screen_name=localheinz) and [@ergebnis](https://x.com/intent/follow?screen_name=ergebnis) on X.
