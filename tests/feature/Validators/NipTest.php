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

final class NipTest extends TestCase
{
    #[Test]
    public function should_render_message_when_nip_is_invalid(): void
    {
        self::assertSame(
            '"1645865778" must be a Polish VAT identification number',
            self::catch(fn() => v::nip()->assert('1645865778'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_nip_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"1645865777" must not be a Polish VAT identification number',
            self::catch(fn() => v::not(v::nip())->assert('1645865777'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_nip_is_invalid(): void
    {
        self::assertSame(
            '- "1645865778" must be a Polish VAT identification number',
            self::catch(fn() => v::nip()->assert('1645865778'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_nip_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "1645865777" must not be a Polish VAT identification number',
            self::catch(fn() => v::not(v::nip())->assert('1645865777'))->getFullMessage(),
        );
    }
}
