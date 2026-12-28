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

final class InTest extends TestCase
{
    #[Test]
    public function should_render_message_when_in_is_invalid(): void
    {
        self::assertSame(
            '1 must be in `[3, 2]`',
            self::catch(fn() => v::in([3, 2])->assert(1))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_in_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"foo" must not be in "foobar"',
            self::catch(fn() => v::not(v::in('foobar'))->assert('foo'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_in_is_invalid(): void
    {
        self::assertSame(
            '- "2" must be in `[2, "1", 3]`',
            self::catch(fn() => v::in([2, '1', 3])->assert('2'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_in_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "1" must not be in `[2, "1", 3]`',
            self::catch(fn() => v::not(v::in([2, '1', 3]))->assert('1'))->getFullMessage(),
        );
    }
}
