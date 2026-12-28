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

final class ArrayValTest extends TestCase
{
    #[Test]
    public function should_render_message_when_array_val_is_invalid(): void
    {
        self::assertSame(
            '"Bla %123" must be an array',
            self::catch(fn() => v::arrayVal()->assert('Bla %123'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_array_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`[42]` must not be an array',
            self::catch(fn() => v::not(v::arrayVal())->assert([42]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_array_val_is_invalid(): void
    {
        self::assertSame(
            '- `stdClass {}` must be an array',
            self::catch(fn() => v::arrayVal()->assert(new stdClass()))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_array_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `ArrayObject { getArrayCopy() => [2, 3] }` must not be an array',
            self::catch(fn() => v::not(v::arrayVal())->assert(new ArrayObject([2, 3])))->getFullMessage(),
        );
    }
}
