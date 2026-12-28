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

final class ExecutableTest extends TestCase
{
    #[Test]
    public function should_render_message_when_executable_is_invalid(): void
    {
        self::assertSame(
            '"bar" must be an accessible existing executable file',
            self::catch(fn() => v::executable()->assert('bar'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_executable_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"tests/fixtures/executable" must not be an accessible existing executable file',
            self::catch(fn() => v::not(v::executable())->assert('tests/fixtures/executable'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_executable_is_invalid(): void
    {
        self::assertSame(
            '- "bar" must be an accessible existing executable file',
            self::catch(fn() => v::executable()->assert('bar'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_executable_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "tests/fixtures/executable" must not be an accessible existing executable file',
            self::catch(fn() => v::not(v::executable())->assert('tests/fixtures/executable'))->getFullMessage(),
        );
    }
}
