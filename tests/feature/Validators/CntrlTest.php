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

final class CntrlTest extends TestCase
{
    #[Test]
    public function should_render_message_when_control_is_invalid(): void
    {
        self::assertSame(
            '"16-50" must consist only of control characters',
            self::catch(fn() => v::control()->assert('16-50'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_control_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '"16-50" must consist only of control characters or "16"',
            self::catch(fn() => v::control('16')->assert('16-50'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_control_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"\\n" must not consist only of control characters',
            self::catch(fn() => v::not(v::control())->assert("\n"))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_control_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '"16\\n" must not consist only of control characters or "16"',
            self::catch(fn() => v::not(v::control('16'))->assert("16\n"))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_control_is_invalid(): void
    {
        self::assertSame(
            '- "Foo" must consist only of control characters',
            self::catch(fn() => v::control()->assert('Foo'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_control_is_invalid_with_extra_characters(): void
    {
        self::assertSame(
            '- "Foo" must consist only of control characters or "Bar"',
            self::catch(fn() => v::control('Bar')->assert('Foo'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_control_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "\\n" must not consist only of control characters',
            self::catch(fn() => v::not(v::control())->assert("\n"))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_control_is_valid_on_negated_rule_with_extra_characters(): void
    {
        self::assertSame(
            '- "Bar\\n" must not consist only of control characters or "Bar"',
            self::catch(fn() => v::not(v::control('Bar'))->assert("Bar\n"))->getFullMessage(),
        );
    }
}
