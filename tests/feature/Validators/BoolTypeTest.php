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

final class BoolTypeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_bool_type_is_invalid(): void
    {
        self::assertSame(
            '"teste" must be a boolean',
            self::catch(fn() => v::boolType()->assert('teste'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_bool_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`true` must not be a boolean',
            self::catch(fn() => v::not(v::boolType())->assert(true))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_bool_type_is_invalid(): void
    {
        self::assertSame(
            '- `[]` must be a boolean',
            self::catch(fn() => v::boolType()->assert([]))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_bool_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `false` must not be a boolean',
            self::catch(fn() => v::not(v::boolType())->assert(false))->getFullMessage(),
        );
    }
}
