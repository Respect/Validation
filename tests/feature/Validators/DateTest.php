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

final class DateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        date_default_timezone_set('UTC');
    }

    #[Test]
    public function should_render_message_when_date_is_invalid(): void
    {
        self::assertSame(
            '"2018-01-29T08:32:54+00:00" must be a date in the "2005-12-30" format',
            self::catch(fn() => v::date()->assert('2018-01-29T08:32:54+00:00'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_date_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"2018-01-29" must not be a date in the "2005-12-30" format',
            self::catch(fn() => v::not(v::date())->assert('2018-01-29'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_date_is_invalid(): void
    {
        self::assertSame(
            '- "2018-01-29T08:32:54+00:00" must be a date in the "2005-12-30" format',
            self::catch(fn() => v::date()->assert('2018-01-29T08:32:54+00:00'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_date_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "29/01/2018" must not be a date in the "30/12/2005" format',
            self::catch(fn() => v::not(v::date('d/m/Y'))->assert('29/01/2018'))->getFullMessage(),
        );
    }
}
