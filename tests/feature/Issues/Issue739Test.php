<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Issues;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class Issue739Test extends TestCase
{
    #[Test]
    public function should_render_the_message_of_the_first_rule_when_a_conditional_rule_fails(): void
    {
        $exception = self::catch(fn() => v::when(v::alwaysInvalid(), v::alwaysValid())->assert('foo'));

        self::assertSame('"foo" is invalid', $exception->getMessage());
        self::assertSame('- "foo" is invalid', $exception->getFullMessage());
        self::assertSame(['alwaysInvalid' => '"foo" is invalid'], $exception->getMessages());
    }
}
