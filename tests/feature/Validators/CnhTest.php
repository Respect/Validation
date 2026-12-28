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

final class CnhTest extends TestCase
{
    #[Test]
    public function should_render_message_when_cnh_is_invalid(): void
    {
        self::assertSame(
            '"batman" must be a CNH',
            self::catch(fn() => v::cnh()->assert('batman'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_cnh_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"02650306461" must not be a CNH',
            self::catch(fn() => v::not(v::cnh())->assert('02650306461'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_cnh_is_invalid(): void
    {
        self::assertSame(
            '- "bruce wayne" must be a CNH',
            self::catch(fn() => v::cnh()->assert('bruce wayne'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_cnh_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "02650306461" must not be a CNH',
            self::catch(fn() => v::not(v::cnh())->assert('02650306461'))->getFullMessage(),
        );
    }
}
