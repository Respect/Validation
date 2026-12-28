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

final class IterableValTest extends TestCase
{
    #[Test]
    public function should_render_message_when_iterable_val_is_invalid(): void
    {
        self::assertSame(
            '3 must be iterable',
            self::catch(fn() => v::iterableVal()->assert(3))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_iterable_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`[2, 3]` must not be iterable',
            self::catch(fn() => v::not(v::iterableVal())->assert([2, 3]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_iterable_val_is_invalid(): void
    {
        self::assertSame(
            '- "String" must be iterable',
            self::catch(fn() => v::iterableVal()->assert('String'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_iterable_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `stdClass {}` must not be iterable',
            self::catch(fn() => v::not(v::iterableVal())->assert(new stdClass()))->getFullMessage(),
        );
    }
}
