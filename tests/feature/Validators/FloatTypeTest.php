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

final class FloatTypeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_float_type_is_invalid(): void
    {
        self::assertSame(
            '"42.33" must be a float',
            self::catch(fn() => v::floatType()->assert('42.33'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_float_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`INF` must not be a float',
            self::catch(fn() => v::not(v::floatType())->assert(INF))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_float_type_is_invalid(): void
    {
        self::assertSame(
            '- `true` must be a float',
            self::catch(fn() => v::floatType()->assert(true))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_float_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 2.0 must not be a float',
            self::catch(fn() => v::not(v::floatType())->assert(2.0))->getFullMessage(),
        );
    }
}
