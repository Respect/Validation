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

final class CountableTest extends TestCase
{
    #[Test]
    public function should_render_message_when_countable_is_invalid(): void
    {
        self::assertSame(
            '1.0 must be countable',
            self::catch(fn() => v::countable()->assert(1.0))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_countable_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`[]` must not be countable',
            self::catch(fn() => v::not(v::countable())->assert([]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_countable_is_invalid(): void
    {
        self::assertSame(
            '- "Not countable!" must be countable',
            self::catch(fn() => v::countable()->assert('Not countable!'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_countable_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `ArrayObject { getArrayCopy() => [] }` must not be countable',
            self::catch(fn() => v::not(v::countable())->assert(new ArrayObject()))->getFullMessage(),
        );
    }
}
