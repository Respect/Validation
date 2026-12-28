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

final class PositiveTest extends TestCase
{
    #[Test]
    public function should_render_message_when_positive_is_invalid(): void
    {
        self::assertSame(
            '-10 must be a positive number',
            self::catch(fn() => v::positive()->assert(-10))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_positive_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '16 must not be a positive number',
            self::catch(fn() => v::not(v::positive())->assert(16))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_positive_is_invalid(): void
    {
        self::assertSame(
            '- "a" must be a positive number',
            self::catch(fn() => v::positive()->assert('a'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_positive_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "165" must not be a positive number',
            self::catch(fn() => v::not(v::positive())->assert('165'))->getFullMessage(),
        );
    }
}
