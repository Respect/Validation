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

final class LowercaseTest extends TestCase
{
    #[Test]
    public function should_render_message_when_lowercase_is_invalid(): void
    {
        self::assertSame(
            '"UPPERCASE" must consist only of lowercase letters',
            self::catch(fn() => v::lowercase()->assert('UPPERCASE'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_lowercase_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"lowercase" must not consist only of lowercase letters',
            self::catch(fn() => v::not(v::lowercase())->assert('lowercase'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_lowercase_is_invalid(): void
    {
        self::assertSame(
            '- "UPPERCASE" must consist only of lowercase letters',
            self::catch(fn() => v::lowercase()->assert('UPPERCASE'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_lowercase_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "lowercase" must not consist only of lowercase letters',
            self::catch(fn() => v::not(v::lowercase())->assert('lowercase'))->getFullMessage(),
        );
    }
}
