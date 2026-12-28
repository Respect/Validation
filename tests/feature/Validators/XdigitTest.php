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

final class XdigitTest extends TestCase
{
    #[Test]
    public function should_render_message_when_xdigit_is_invalid(): void
    {
        self::assertSame(
            '"aaa%a" must consist only of hexadecimal digits',
            self::catch(fn() => v::xdigit()->assert('aaa%a'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_xdigit_with_custom_alternative_is_invalid(): void
    {
        self::assertSame(
            '"bbb%b" must consist only of hexadecimal digits or " "',
            self::catch(fn() => v::xdigit(' ')->assert('bbb%b'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_xdigit_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"ccccc" must not consist only of hexadecimal digits',
            self::catch(fn() => v::not(v::xdigit())->assert('ccccc'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_xdigit_with_custom_alternative_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"ddd%d" must not consist only of hexadecimal digits or "% "',
            self::catch(fn() => v::not(v::xdigit('% '))->assert('ddd%d'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_xdigit_is_invalid(): void
    {
        self::assertSame(
            '- "eee^e" must consist only of hexadecimal digits',
            self::catch(fn() => v::xdigit()->assert('eee^e'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_xdigit_with_custom_alternative_is_invalid(): void
    {
        self::assertSame(
            '- "000^0" must consist only of hexadecimal digits or "* &%"',
            self::catch(fn() => v::xdigit('* &%')->assert('000^0'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_xdigit_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "fffff" must not consist only of hexadecimal digits',
            self::catch(fn() => v::not(v::xdigit())->assert('fffff'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_xdigit_with_custom_alternative_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "111^1" must not consist only of hexadecimal digits or "^"',
            self::catch(fn() => v::not(v::xdigit('^'))->assert('111^1'))->getFullMessage(),
        );
    }
}
