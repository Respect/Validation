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

final class PunctTest extends TestCase
{
    #[Test]
    public function should_render_message_when_punct_is_invalid(): void
    {
        self::assertSame(
            '"a" must consist only of punctuation characters',
            self::catch(fn() => v::punct()->assert('a'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_punct_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"." must not consist only of punctuation characters',
            self::catch(fn() => v::not(v::punct())->assert('.'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_punct_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '"b" must consist only of punctuation characters or "c"',
            self::catch(fn() => v::punct('c')->assert('b'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_punct_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '"?" must not consist only of punctuation characters or "d"',
            self::catch(fn() => v::not(v::punct('d'))->assert('?'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_punct_is_invalid(): void
    {
        self::assertSame(
            '- "e" must consist only of punctuation characters',
            self::catch(fn() => v::punct()->assert('e'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_punct_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '- "g" must consist only of punctuation characters or "f"',
            self::catch(fn() => v::punct('f')->assert('g'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_punct_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "!" must not consist only of punctuation characters',
            self::catch(fn() => v::not(v::punct())->assert('!'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_punct_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '- ";" must not consist only of punctuation characters or "h"',
            self::catch(fn() => v::not(v::punct('h'))->assert(';'))->getFullMessage(),
        );
    }
}
