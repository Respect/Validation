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

final class FactorTest extends TestCase
{
    #[Test]
    public function should_render_message_when_factor_is_invalid(): void
    {
        self::assertSame(
            '2 must be a factor of 3',
            self::catch(fn() => v::factor(3)->assert(2))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_factor_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '300 must not be a factor of 0',
            self::catch(fn() => v::not(v::factor(0))->assert(300))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_factor_is_invalid(): void
    {
        self::assertSame(
            '- 3 must be a factor of 5',
            self::catch(fn() => v::factor(5)->assert(3))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_factor_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 1 must not be a factor of 6',
            self::catch(fn() => v::not(v::factor(6))->assert(1))->getFullMessage(),
        );
    }
}
