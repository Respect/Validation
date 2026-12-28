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

final class ImeiTest extends TestCase
{
    #[Test]
    public function should_render_message_when_imei_is_invalid(): void
    {
        self::assertSame(
            '"490154203237512" must be an IMEI number',
            self::catch(fn() => v::imei()->assert('490154203237512'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_imei_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"350077523237513" must not be an IMEI number',
            self::catch(fn() => v::not(v::imei())->assert('350077523237513'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_imei_is_invalid(): void
    {
        self::assertSame(
            '- `null` must be an IMEI number',
            self::catch(fn() => v::imei()->assert(null))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_imei_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "356938035643809" must not be an IMEI number',
            self::catch(fn() => v::not(v::imei())->assert('356938035643809'))->getFullMessage(),
        );
    }
}
