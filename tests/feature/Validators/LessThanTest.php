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

final class LessThanTest extends TestCase
{
    #[Test]
    public function should_render_message_when_less_than_is_invalid(): void
    {
        self::assertSame(
            '21 must be less than 12',
            self::catch(fn() => v::lessThan(12)->assert(21))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_less_than_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"yesterday" must not be less than "today"',
            self::catch(fn() => v::not(v::lessThan('today'))->assert('yesterday'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_less_than_is_invalid(): void
    {
        self::assertSame(
            '- "2018-09-09" must be less than "1988-09-09"',
            self::catch(fn() => v::lessThan('1988-09-09')->assert('2018-09-09'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_less_than_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "a" must not be less than "b"',
            self::catch(fn() => v::not(v::lessThan('b'))->assert('a'))->getFullMessage(),
        );
    }
}
