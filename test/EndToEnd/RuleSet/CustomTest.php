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

namespace Ergebnis\Rector\Config\Test\EndToEnd\RuleSet;

use Ergebnis\Rector\Config;
use Ergebnis\Rector\Config\RuleSet;
use PHPUnit\Framework;


#[Framework\Attributes\CoversNothing]
final class CustomTest extends AbstractRuleSetTestCase
{
    protected static function createRuleSet(): RuleSet
    {
        return RuleSet\Custom::create();
    }
}
