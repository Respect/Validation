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

final class StartsWithTest extends TestCase
{
    #[Test]
    public function should_render_message_when_starts_with_is_invalid(): void
    {
        self::assertSame(
            '`["a", "b"]` must start with "b"',
            self::catch(fn() => v::startsWith('b')->assert(['a', 'b']))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_starts_with_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`[1.1, 2.2]` must not start with 1.1',
            self::catch(fn() => v::not(v::startsWith(1.1))->assert([1.1, 2.2]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_starts_with_is_invalid(): void
    {
        self::assertSame(
            '- `[3.3, 4.4]` must start with "3.3"',
            self::catch(fn() => v::startsWith('3.3')->assert([3.3, 4.4]))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_starts_with_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `["c", "d"]` must not start with "c"',
            self::catch(fn() => v::not(v::startsWith('c'))->assert(['c', 'd']))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_starts_with_multiple_values_is_invalid(): void
    {
        self::assertSame(
            '"John Doe" must start with "Mr." or "Dr."',
            self::catch(fn() => v::startsWith('Mr.', 'Dr.')->assert('John Doe'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_starts_with_multiple_values_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "Dr. John Doe" must not start with "Mr." or "Dr."',
            self::catch(fn() => v::not(v::startsWith('Mr.', 'Dr.'))->assert('Dr. John Doe'))->getFullMessage(),
        );
    }
}
