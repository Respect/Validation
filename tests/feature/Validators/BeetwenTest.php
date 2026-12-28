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

final class BeetwenTest extends TestCase
{
    #[Test]
    public function should_render_message_when_between_is_invalid(): void
    {
        self::assertSame(
            '0 must be between 1 and 2',
            self::catch(fn() => v::between(1, 2)->assert(0))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_between_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"today" must not be between "yesterday" and "tomorrow"',
            self::catch(fn() => v::not(v::between('yesterday', 'tomorrow'))->assert('today'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_between_is_invalid(): void
    {
        self::assertSame(
            '- "d" must be between "a" and "c"',
            self::catch(fn() => v::between('a', 'c')->assert('d'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_between_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 0 must not be between `-INF` and `INF`',
            self::catch(fn() => v::not(v::between(-INF, INF))->assert(0))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_input_is_at_the_start_of_the_range_on_negated_rule(): void
    {
        self::assertSame(
            '- "a" must not be between "a" and "b"',
            self::catch(fn() => v::not(v::between('a', 'b'))->assert('a'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_input_is_near_the_end_of_the_range_on_negated_rule(): void
    {
        self::assertSame(
            '- 41 must not be between 1 and 42',
            self::catch(fn() => v::not(v::between(1, 42))->assert(41))->getFullMessage(),
        );
    }
}
