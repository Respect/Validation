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

final class SpaceTest extends TestCase
{
    #[Test]
    public function should_render_message_when_space_is_invalid(): void
    {
        self::assertSame(
            '"ab" must consist only of space characters',
            self::catch(fn() => v::space()->assert('ab'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_space_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"\\t" must not consist only of space characters',
            self::catch(fn() => v::not(v::space())->assert("\t"))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_space_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '"cd" must consist only of space characters or "c"',
            self::catch(fn() => v::space('c')->assert('cd'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_space_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '"\\r" must not consist only of space characters or "def"',
            self::catch(fn() => v::not(v::space('def'))->assert("\r"))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_space_is_invalid(): void
    {
        self::assertSame(
            '- "ef" must consist only of space characters',
            self::catch(fn() => v::space()->assert('ef'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_space_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '- "gh" must consist only of space characters or "e"',
            self::catch(fn() => v::space('e')->assert('gh'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_space_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "\\n" must not consist only of space characters',
            self::catch(fn() => v::not(v::space())->assert("\n"))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_space_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '- " k" must not consist only of space characters or "yk"',
            self::catch(fn() => v::not(v::space('yk'))->assert(' k'))->getFullMessage(),
        );
    }
}
