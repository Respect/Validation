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

final class NifTest extends TestCase
{
    #[Test]
    public function should_render_message_when_nif_is_invalid(): void
    {
        self::assertSame(
            '"06357771Q" must be a NIF',
            self::catch(fn() => v::nif()->assert('06357771Q'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_nif_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"71110316C" must not be a NIF',
            self::catch(fn() => v::not(v::nif())->assert('71110316C'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_nif_is_invalid(): void
    {
        self::assertSame(
            '- "06357771Q" must be a NIF',
            self::catch(fn() => v::nif()->assert('06357771Q'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_nif_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "R1332622H" must not be a NIF',
            self::catch(fn() => v::not(v::nif())->assert('R1332622H'))->getFullMessage(),
        );
    }
}
