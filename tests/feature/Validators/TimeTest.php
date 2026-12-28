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

final class TimeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        date_default_timezone_set('UTC');
    }

    #[Test]
    public function should_render_message_when_time_is_invalid(): void
    {
        self::assertSame(
            '"2018-01-30" must be a time in the "23:59:59" format',
            self::catch(fn() => v::time()->assert('2018-01-30'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_time_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"09:25:46" must not be a time in the "23:59:59" format',
            self::catch(fn() => v::not(v::time())->assert('09:25:46'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_time_is_invalid(): void
    {
        self::assertSame(
            '- "2018-01-30" must be a time in the "23:59:59" format',
            self::catch(fn() => v::time()->assert('2018-01-30'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_time_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "8:13 AM" must not be a time in the "11:59 PM" format',
            self::catch(fn() => v::not(v::time('g:i A'))->assert('8:13 AM'))->getFullMessage(),
        );
    }
}
