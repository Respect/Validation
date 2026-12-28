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

final class LessThanOrEqualTest extends TestCase
{
    #[Test]
    public function should_render_message_when_less_than_or_equal_is_invalid(): void
    {
        self::assertSame(
            '11 must be less than or equal to 10',
            self::catch(fn() => v::lessThanOrEqual(10)->assert(11))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_less_than_or_equal_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '5 must be greater than 10',
            self::catch(fn() => v::not(v::lessThanOrEqual(10))->assert(5))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_less_than_or_equal_is_invalid(): void
    {
        self::assertSame(
            '- "tomorrow" must be less than or equal to "today"',
            self::catch(fn() => v::lessThanOrEqual('today')->assert('tomorrow'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_less_than_or_equal_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "a" must be greater than "b"',
            self::catch(fn() => v::not(v::lessThanOrEqual('b'))->assert('a'))->getFullMessage(),
        );
    }
}
