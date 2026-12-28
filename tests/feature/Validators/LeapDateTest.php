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

final class LeapDateTest extends TestCase
{
    #[Test]
    public function should_render_message_when_leap_date_is_invalid(): void
    {
        self::assertSame(
            '"1989-02-29" must be a leap date',
            self::catch(fn() => v::leapDate('Y-m-d')->assert('1989-02-29'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_leap_date_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"1988-02-29" must not be a leap date',
            self::catch(fn() => v::not(v::leapDate('Y-m-d'))->assert('1988-02-29'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_leap_date_is_invalid(): void
    {
        self::assertSame(
            '- "1990-02-29" must be a leap date',
            self::catch(fn() => v::leapDate('Y-m-d')->assert('1990-02-29'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_leap_date_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "1992-02-29" must not be a leap date',
            self::catch(fn() => v::not(v::leapDate('Y-m-d'))->assert('1992-02-29'))->getFullMessage(),
        );
    }
}
