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
use stdClass;

final class ObjectTypeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_object_type_is_invalid(): void
    {
        self::assertSame(
            '`[]` must be an object',
            self::catch(fn() => v::objectType()->assert([]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_object_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`stdClass {}` must not be an object',
            self::catch(fn() => v::not(v::objectType())->assert(new stdClass()))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_object_type_is_invalid(): void
    {
        self::assertSame(
            '- "test" must be an object',
            self::catch(fn() => v::objectType()->assert('test'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_object_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `ArrayObject { getArrayCopy() => [] }` must not be an object',
            self::catch(fn() => v::not(v::objectType())->assert(new ArrayObject()))->getFullMessage(),
        );
    }
}
