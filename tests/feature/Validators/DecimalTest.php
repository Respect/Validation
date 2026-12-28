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

final class DecimalTest extends TestCase
{
    #[Test]
    public function should_render_message_when_decimal_is_invalid(): void
    {
        self::assertSame(
            '0.1234 must have 3 decimal places',
            self::catch(fn() => v::decimal(3)->assert(0.1234))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_decimal_is_invalid(): void
    {
        self::assertSame(
            '- 0.123 must have 2 decimal places',
            self::catch(fn() => v::decimal(2)->assert(0.123))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_decimal_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '0.12345 must not have 5 decimal places',
            self::catch(fn() => v::not(v::decimal(5))->assert(0.12345))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_decimal_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 0.34 must not have 2 decimal places',
            self::catch(fn() => v::not(v::decimal(2))->assert(0.34))->getFullMessage(),
        );
    }
}
