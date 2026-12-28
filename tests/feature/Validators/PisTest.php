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

final class PisTest extends TestCase
{
    #[Test]
    public function should_render_message_when_pis_is_invalid(): void
    {
        self::assertSame(
            '"this thing" must be a PIS number',
            self::catch(fn() => v::pis()->assert('this thing'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_pis_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"120.6671.406-4" must not be a PIS number',
            self::catch(fn() => v::not(v::pis())->assert('120.6671.406-4'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_pis_is_invalid(): void
    {
        self::assertSame(
            '- "your mother" must be a PIS number',
            self::catch(fn() => v::pis()->assert('your mother'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_pis_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "120.9378.174-5" must not be a PIS number',
            self::catch(fn() => v::not(v::pis())->assert('120.9378.174-5'))->getFullMessage(),
        );
    }
}
