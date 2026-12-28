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

use function date_default_timezone_set;

final class DateTimeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        date_default_timezone_set('UTC');
    }

    #[Test]
    public function should_render_message_when_date_time_is_invalid(): void
    {
        self::assertSame(
            '"FooBarBazz" must be a date/time',
            self::catch(fn() => v::dateTime()->assert('FooBarBazz'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_date_time_is_invalid_with_a_custom_format(): void
    {
        self::assertSame(
            '"06-12-1995" must be a date/time in the "2005-12-30T01:02:03+00:00" format',
            self::catch(fn() => v::dateTime('c')->assert('06-12-1995'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_date_time_is_invalid(): void
    {
        self::assertSame(
            '- "QuxQuuxx" must be a date/time',
            self::catch(fn() => v::dateTime()->assert('QuxQuuxx'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_date_time_is_invalid_with_a_custom_format(): void
    {
        self::assertSame(
            '- 2018013030 must be a date/time in the "Fri, 30 Dec 2005 01:02:03 +0000" format',
            self::catch(fn() => v::dateTime('r')->assert(2018013030))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_date_time_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"4 days ago" must not be a date/time',
            self::catch(fn() => v::not(v::dateTime())->assert('4 days ago'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_date_time_is_valid_on_negated_rule_with_a_custom_format(): void
    {
        self::assertSame(
            '"1988-09-09" must not be a date/time in the "2005-12-30" format',
            self::catch(fn() => v::not(v::dateTime('Y-m-d'))->assert('1988-09-09'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_date_time_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "+3 weeks" must not be a date/time',
            self::catch(fn() => v::not(v::dateTime())->assert('+3 weeks'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_date_time_is_valid_on_negated_rule_with_a_custom_format(): void
    {
        self::assertSame(
            '- "23/07/99" must not be a date/time in the "30/12/05" format',
            self::catch(fn() => v::not(v::dateTime('d/m/y'))->assert('23/07/99'))->getFullMessage(),
        );
    }
}
