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

final class VowelTest extends TestCase
{
    #[Test]
    public function should_render_message_when_vowel_is_invalid(): void
    {
        self::assertSame(
            '"b" must consist of vowels only',
            self::catch(fn() => v::vowel()->assert('b'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_vowel_with_custom_alternative_is_invalid(): void
    {
        self::assertSame(
            '"d" must consist of vowels or "c"',
            self::catch(fn() => v::vowel('c')->assert('d'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_vowel_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"a" must not consist of vowels only',
            self::catch(fn() => v::not(v::vowel())->assert('a'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_vowel_with_custom_alternative_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"e" must not consist of vowels or "f"',
            self::catch(fn() => v::not(v::vowel('f'))->assert('e'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_vowel_is_invalid(): void
    {
        self::assertSame(
            '- "g" must consist of vowels only',
            self::catch(fn() => v::vowel()->assert('g'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_vowel_with_custom_alternative_is_invalid(): void
    {
        self::assertSame(
            '- "j" must consist of vowels or "h"',
            self::catch(fn() => v::vowel('h')->assert('j'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_vowel_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "i" must not consist of vowels only',
            self::catch(fn() => v::not(v::vowel())->assert('i'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_vowel_with_custom_alternative_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "o" must not consist of vowels or "k"',
            self::catch(fn() => v::not(v::vowel('k'))->assert('o'))->getFullMessage(),
        );
    }
}
