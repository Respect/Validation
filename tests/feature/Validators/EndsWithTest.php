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
use Respect\Validation\Exceptions\ValidationException;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class EndsWithTest extends TestCase
{
    #[Test]
    public function should_render_message_when_ends_with_is_invalid(): void
    {
        self::assertSame(
            '"bar" must end with "foo"',
            self::catch(fn() => v::endsWith('foo')->assert('bar'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_ends_with_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`["bar", "foo"]` must not end with "foo"',
            self::catch(fn() => v::not(v::endsWith('foo'))->assert(['bar', 'foo']))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_ends_with_is_invalid(): void
    {
        self::assertSame(
            '- "" must end with "foo"',
            self::catch(fn() => v::endsWith('foo')->assert(''))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_ends_with_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `["bar", "foo"]` must not end with "foo"',
            self::catch(fn() => v::not(v::endsWith('foo'))->assert(['bar', 'foo']))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_ends_with_is_invalid_with_multiple_end_values(): void
    {
        self::assertSame(
            '"John Doe" must end with "Mr." or "Dr."',
            self::catch(fn() => v::endsWith('Mr.', 'Dr.')->assert('John Doe'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_ends_with_is_valid_on_negated_rule_with_multiple_end_values(): void
    {
        self::assertSame(
            '- "John Doe, PhD." must not end with "divorced." or "PhD."',
            self::catch(fn() => v::not(v::endsWith('divorced.', 'PhD.'))->assert('John Doe, PhD.'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_throw_when_input_or_end_value_is_not_a_string(): void
    {
        self::assertInstanceOf(
            ValidationException::class,
            self::catch(fn() => v::endsWith('foo')->assert(123)),
        );
        self::assertInstanceOf(
            ValidationException::class,
            self::catch(fn() => v::endsWith(123)->assert('foo')),
        );
    }
}
