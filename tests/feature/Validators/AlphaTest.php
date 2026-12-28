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

final class AlphaTest extends TestCase
{
    #[Test]
    public function should_render_message_when_alpha_is_invalid(): void
    {
        self::assertSame(
            '"aaa%a" must consist only of letters (a-z)',
            self::catch(fn() => v::alpha()->assert('aaa%a'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_alpha_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '"bbb%b" must consist only of letters (a-z) or " "',
            self::catch(fn() => v::alpha(' ')->assert('bbb%b'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_alpha_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"ccccc" must not consist only of letters (a-z)',
            self::catch(fn() => v::not(v::alpha())->assert('ccccc'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_alpha_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '"ddd%d" must not consist only of letters (a-z) or "% "',
            self::catch(fn() => v::not(v::alpha('% '))->assert('ddd%d'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_alpha_is_invalid(): void
    {
        self::assertSame(
            '- "eee^e" must consist only of letters (a-z)',
            self::catch(fn() => v::alpha()->assert('eee^e'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_alpha_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "fffff" must not consist only of letters (a-z)',
            self::catch(fn() => v::not(v::alpha())->assert('fffff'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_alpha_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '- "ggg^g" must consist only of letters (a-z) or "* &%"',
            self::catch(fn() => v::alpha('* &%')->assert('ggg^g'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_alpha_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '- "hhh^h" must not consist only of letters (a-z) or "^"',
            self::catch(fn() => v::not(v::alpha('^'))->assert('hhh^h'))->getFullMessage(),
        );
    }
}
