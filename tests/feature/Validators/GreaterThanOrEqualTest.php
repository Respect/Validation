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

use const INF;

final class GreaterThanOrEqualTest extends TestCase
{
    #[Test]
    public function should_render_message_when_greater_than_or_equal_is_invalid(): void
    {
        self::assertSame(
            '10 must be greater than or equal to `INF`',
            self::catch(fn() => v::greaterThanOrEqual(INF)->assert(10))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_greater_than_or_equal_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`INF` must be less than 5',
            self::catch(fn() => v::not(v::greaterThanOrEqual(5))->assert(INF))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_greater_than_or_equal_is_invalid(): void
    {
        self::assertSame(
            '- "yesterday" must be greater than or equal to "today"',
            self::catch(fn() => v::greaterThanOrEqual('today')->assert('yesterday'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_greater_than_or_equal_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "z" must be less than "a"',
            self::catch(fn() => v::not(v::greaterThanOrEqual('a'))->assert('z'))->getFullMessage(),
        );
    }
}
