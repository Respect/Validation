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
use stdClass;

use const INF;

final class InfiniteTest extends TestCase
{
    #[Test]
    public function should_render_message_when_infinite_is_invalid(): void
    {
        self::assertSame(
            '-9 must be an infinite number',
            self::catch(fn() => v::infinite()->assert(-9))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_infinite_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`INF` must not be an infinite number',
            self::catch(fn() => v::not(v::infinite())->assert(INF))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_infinite_is_invalid(): void
    {
        self::assertSame(
            '- `stdClass {}` must be an infinite number',
            self::catch(fn() => v::infinite()->assert(new stdClass()))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_infinite_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `-INF` must not be an infinite number',
            self::catch(fn() => v::not(v::infinite())->assert(INF * -1))->getFullMessage(),
        );
    }
}
