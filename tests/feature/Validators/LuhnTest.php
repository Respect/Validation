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

final class LuhnTest extends TestCase
{
    #[Test]
    public function should_render_message_when_luhn_is_invalid(): void
    {
        self::assertSame(
            '"2222400041240021" must be a Luhn number',
            self::catch(fn() => v::luhn()->assert('2222400041240021'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_luhn_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"2223000048400011" must not be a Luhn number',
            self::catch(fn() => v::not(v::luhn())->assert('2223000048400011'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_luhn_is_invalid(): void
    {
        self::assertSame(
            '- "340316193809334" must be a Luhn number',
            self::catch(fn() => v::luhn()->assert('340316193809334'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_luhn_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "6011000990139424" must not be a Luhn number',
            self::catch(fn() => v::not(v::luhn())->assert('6011000990139424'))->getFullMessage(),
        );
    }
}
