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

final class AlnumTest extends TestCase
{
    #[Test]
    public function should_render_message_when_alnum_is_invalid(): void
    {
        self::assertSame(
            '"abc%1" must consist only of letters (a-z) and digits (0-9)',
            self::catch(fn() => v::alnum()->assert('abc%1'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_alnum_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '"abc%2" must consist only of letters (a-z), digits (0-9), or " "',
            self::catch(fn() => v::alnum(' ')->assert('abc%2'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_alnum_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"abcd3" must not consist only of letters (a-z) or digits (0-9)',
            self::catch(fn() => v::not(v::alnum())->assert('abcd3'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_alnum_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '"abc%4" must not consist only of letters (a-z), digits (0-9), or "% "',
            self::catch(fn() => v::not(v::alnum('% '))->assert('abc%4'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_alnum_is_invalid(): void
    {
        self::assertSame(
            '- "abc^1" must consist only of letters (a-z) and digits (0-9)',
            self::catch(fn() => v::alnum()->assert('abc^1'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_alnum_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "abcd2" must not consist only of letters (a-z) or digits (0-9)',
            self::catch(fn() => v::not(v::alnum())->assert('abcd2'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_alnum_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '- "abc^3" must consist only of letters (a-z), digits (0-9), or "* &%"',
            self::catch(fn() => v::alnum('* &%')->assert('abc^3'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_alnum_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '- "abc^4" must not consist only of letters (a-z), digits (0-9), or "^"',
            self::catch(fn() => v::not(v::alnum('^'))->assert('abc^4'))->getFullMessage(),
        );
    }
}
