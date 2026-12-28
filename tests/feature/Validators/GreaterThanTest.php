<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class GreaterThanTest extends TestCase
{
    #[Test]
    public function should_render_message_when_greater_than_is_invalid(): void
    {
        self::assertSame(
            '12 must be greater than 21',
            self::catch(fn() => v::greaterThan(21)->assert(12))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_greater_than_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"today" must not be greater than "yesterday"',
            self::catch(fn() => v::not(v::greaterThan('yesterday'))->assert('today'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_greater_than_is_invalid(): void
    {
        self::assertSame(
            '- "1988-09-09" must be greater than "2018-09-09"',
            self::catch(fn() => v::greaterThan('2018-09-09')->assert('1988-09-09'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_greater_than_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "ba" must not be greater than "a"',
            self::catch(fn() => v::not(v::greaterThan('a'))->assert('ba'))->getFullMessage(),
        );
    }
}
