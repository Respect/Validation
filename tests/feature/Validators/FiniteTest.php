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

final class FiniteTest extends TestCase
{
    #[Test]
    public function should_render_message_when_finite_is_invalid(): void
    {
        self::assertSame(
            '"" must be a finite number',
            self::catch(fn() => v::finite()->assert(''))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_finite_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '10 must not be a finite number',
            self::catch(fn() => v::not(v::finite())->assert(10))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_finite_is_invalid(): void
    {
        self::assertSame(
            '- `[12]` must be a finite number',
            self::catch(fn() => v::finite()->assert([12]))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_finite_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "123456" must not be a finite number',
            self::catch(fn() => v::not(v::finite())->assert('123456'))->getFullMessage(),
        );
    }
}
