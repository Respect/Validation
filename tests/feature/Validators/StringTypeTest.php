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

final class StringTypeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_string_type_is_invalid(): void
    {
        self::assertSame(
            '42 must be a string',
            self::catch(fn() => v::stringType()->assert(42))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_string_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"foo" must not be a string',
            self::catch(fn() => v::not(v::stringType())->assert('foo'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_string_type_is_invalid(): void
    {
        self::assertSame(
            '- `true` must be a string',
            self::catch(fn() => v::stringType()->assert(true))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_string_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "bar" must not be a string',
            self::catch(fn() => v::not(v::stringType())->assert('bar'))->getFullMessage(),
        );
    }
}
