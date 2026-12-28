<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use ArrayObject;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class ArrayTypeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_array_type_is_invalid(): void
    {
        self::assertSame(
            '"teste" must be an array',
            self::catch(fn() => v::arrayType()->assert('teste'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_array_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`[]` must not be an array',
            self::catch(fn() => v::not(v::arrayType())->assert([]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_array_type_is_invalid(): void
    {
        self::assertSame(
            '- `ArrayObject { getArrayCopy() => [] }` must be an array',
            self::catch(fn() => v::arrayType()->assert(new ArrayObject()))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_array_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `[1, 2, 3]` must not be an array',
            self::catch(fn() => v::not(v::arrayType())->assert([1, 2, 3]))->getFullMessage(),
        );
    }
}
