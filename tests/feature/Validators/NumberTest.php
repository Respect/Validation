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

use function acos;

use const NAN;

final class NumberTest extends TestCase
{
    #[Test]
    public function should_render_message_when_number_is_invalid(): void
    {
        self::assertSame(
            '`NaN` must be a number',
            self::catch(fn() => v::number()->assert(acos(1.01)))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_number_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '42 must not be a number',
            self::catch(fn() => v::not(v::number())->assert(42))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_number_is_invalid(): void
    {
        self::assertSame(
            '- `NaN` must be a number',
            self::catch(fn() => v::number()->assert(NAN))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_number_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 42 must not be a number',
            self::catch(fn() => v::not(v::number())->assert(42))->getFullMessage(),
        );
    }
}
