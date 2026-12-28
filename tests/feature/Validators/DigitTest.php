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

final class DigitTest extends TestCase
{
    #[Test]
    public function should_render_message_when_digit_is_invalid(): void
    {
        self::assertSame(
            '"abc" must consist only of digits (0-9)',
            self::catch(fn() => v::digit()->assert('abc'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_digit_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '"a-b" must consist only of digits (0-9) or "-"',
            self::catch(fn() => v::digit('-')->assert('a-b'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_digit_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"123" must not consist only of digits (0-9)',
            self::catch(fn() => v::not(v::digit())->assert('123'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_digit_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '"1-3" must not consist only of digits (0-9) or "-"',
            self::catch(fn() => v::not(v::digit('-'))->assert('1-3'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_digit_is_invalid(): void
    {
        self::assertSame(
            '- "abc" must consist only of digits (0-9)',
            self::catch(fn() => v::digit()->assert('abc'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_digit_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '- "a-b" must consist only of digits (0-9) or "-"',
            self::catch(fn() => v::digit('-')->assert('a-b'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_digit_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "123" must not consist only of digits (0-9)',
            self::catch(fn() => v::not(v::digit())->assert('123'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_digit_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '- "1-3" must not consist only of digits (0-9) or "-"',
            self::catch(fn() => v::not(v::digit('-'))->assert('1-3'))->getFullMessage(),
        );
    }
}
