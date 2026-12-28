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

final class AlwaysInvalidTest extends TestCase
{
    #[Test]
    public function should_render_message_when_always_invalid_is_invalid(): void
    {
        self::assertSame(
            '"whatever" must be valid',
            self::catch(fn() => v::alwaysInvalid()->assert('whatever'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_always_invalid_is_invalid(): void
    {
        self::assertSame(
            '- "" must be valid',
            self::catch(fn() => v::alwaysInvalid()->assert(''))->getFullMessage(),
        );
    }
}
