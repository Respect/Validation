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

final class UppercaseTest extends TestCase
{
    #[Test]
    public function should_render_message_when_uppercase_is_invalid(): void
    {
        self::assertSame(
            '"lowercase" must consist only of uppercase letters',
            self::catch(fn() => v::uppercase()->assert('lowercase'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_uppercase_is_invalid(): void
    {
        self::assertSame(
            '- "lowercase" must consist only of uppercase letters',
            self::catch(fn() => v::uppercase()->assert('lowercase'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_uppercase_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"UPPERCASE" must not consist only of uppercase letters',
            self::catch(fn() => v::not(v::uppercase())->assert('UPPERCASE'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_uppercase_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "UPPERCASE" must not consist only of uppercase letters',
            self::catch(fn() => v::not(v::uppercase())->assert('UPPERCASE'))->getFullMessage(),
        );
    }
}
