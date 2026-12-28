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

final class IntTypeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_int_type_is_invalid(): void
    {
        self::assertSame(
            '`stdClass {}` must be an integer',
            self::catch(fn() => v::intType()->assert(new stdClass()))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_int_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '42 must not be an integer',
            self::catch(fn() => v::not(v::intType())->assert(42))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_int_type_is_invalid(): void
    {
        self::assertSame(
            '- `INF` must be an integer',
            self::catch(fn() => v::intType()->assert(INF))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_int_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 1234567890 must not be an integer',
            self::catch(fn() => v::not(v::intType())->assert(1234567890))->getFullMessage(),
        );
    }
}
