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

final class IntValTest extends TestCase
{
    #[Test]
    public function should_render_message_when_int_val_is_invalid(): void
    {
        self::assertSame(
            '"42.33" must be an integer',
            self::catch(fn() => v::intVal()->assert('42.33'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_int_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '2 must not be an integer',
            self::catch(fn() => v::not(v::intVal())->assert(2))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_int_val_is_invalid(): void
    {
        self::assertSame(
            '- "Foo" must be an integer',
            self::catch(fn() => v::intVal()->assert('Foo'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_int_val_is_valid_on_negated_rule_with_positive_integer(): void
    {
        self::assertSame(
            '- 3 must not be an integer',
            self::catch(fn() => v::not(v::intVal())->assert(3))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_int_val_is_valid_on_negated_rule_with_negative_integer(): void
    {
        self::assertSame(
            '- -42 must not be an integer',
            self::catch(fn() => v::not(v::intVal())->assert(-42))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_int_val_is_valid_on_negated_rule_with_negative_string(): void
    {
        self::assertSame(
            '- "-42" must not be an integer',
            self::catch(fn() => v::not(v::intVal())->assert('-42'))->getFullMessage(),
        );
    }
}
