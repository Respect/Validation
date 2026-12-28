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

final class PeselTest extends TestCase
{
    #[Test]
    public function should_render_message_when_pesel_is_invalid(): void
    {
        self::assertSame(
            '"21120209251" must be a PESEL',
            self::catch(fn() => v::pesel()->assert('21120209251'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_pesel_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"21120209256" must not be a PESEL',
            self::catch(fn() => v::not(v::pesel())->assert('21120209256'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_pesel_is_invalid(): void
    {
        self::assertSame(
            '- "21120209251" must be a PESEL',
            self::catch(fn() => v::pesel()->assert('21120209251'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_pesel_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "21120209256" must not be a PESEL',
            self::catch(fn() => v::not(v::pesel())->assert('21120209256'))->getFullMessage(),
        );
    }
}
