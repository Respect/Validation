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

final class ConsonantTest extends TestCase
{
    #[Test]
    public function should_render_message_when_consonant_is_invalid(): void
    {
        self::assertSame(
            '"aeiou" must consist only of consonants',
            self::catch(fn() => v::consonant()->assert('aeiou'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_consonant_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '"daeiou" must consist only of consonants or "d"',
            self::catch(fn() => v::consonant('d')->assert('daeiou'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_consonant_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"bcd" must not consist only of consonants',
            self::catch(fn() => v::not(v::consonant())->assert('bcd'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_consonant_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '"abcd" must not consist only of consonants or "a"',
            self::catch(fn() => v::not(v::consonant('a'))->assert('abcd'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_consonant_is_invalid(): void
    {
        self::assertSame(
            '- "aeiou" must consist only of consonants',
            self::catch(fn() => v::consonant()->assert('aeiou'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_consonant_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '- "daeiou" must consist only of consonants or "d"',
            self::catch(fn() => v::consonant('d')->assert('daeiou'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_consonant_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "bcd" must not consist only of consonants',
            self::catch(fn() => v::not(v::consonant())->assert('bcd'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_consonant_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '- "abcd" must not consist only of consonants or "a"',
            self::catch(fn() => v::not(v::consonant('a'))->assert('abcd'))->getFullMessage(),
        );
    }
}
