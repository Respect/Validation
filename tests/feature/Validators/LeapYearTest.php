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

final class LeapYearTest extends TestCase
{
    #[Test]
    public function should_render_message_when_leap_year_is_invalid(): void
    {
        self::assertSame(
            '"2009" must be a leap year',
            self::catch(fn() => v::leapYear()->assert('2009'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_leap_year_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"2008" must not be a leap year',
            self::catch(fn() => v::not(v::leapYear())->assert('2008'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_leap_year_is_invalid(): void
    {
        self::assertSame(
            '- "2009-02-29" must be a leap year',
            self::catch(fn() => v::leapYear()->assert('2009-02-29'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_leap_year_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "2008" must not be a leap year',
            self::catch(fn() => v::not(v::leapYear())->assert('2008'))->getFullMessage(),
        );
    }
}
