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

final class OddTest extends TestCase
{
    #[Test]
    public function should_render_message_when_odd_is_invalid(): void
    {
        self::assertSame(
            '2 must be an odd number',
            self::catch(fn() => v::odd()->assert(2))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_odd_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '7 must be an even number',
            self::catch(fn() => v::not(v::odd())->assert(7))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_odd_is_invalid(): void
    {
        self::assertSame(
            '- 2 must be an odd number',
            self::catch(fn() => v::odd()->assert(2))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_odd_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 9 must be an even number',
            self::catch(fn() => v::not(v::odd())->assert(9))->getFullMessage(),
        );
    }
}
