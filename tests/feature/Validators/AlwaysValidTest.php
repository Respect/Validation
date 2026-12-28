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

final class AlwaysValidTest extends TestCase
{
    #[Test]
    public function should_render_message_when_always_valid_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`true` must be invalid',
            self::catch(fn() => v::not(v::alwaysValid())->assert(true))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_always_valid_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `true` must be invalid',
            self::catch(fn() => v::not(v::alwaysValid())->assert(true))->getFullMessage(),
        );
    }
}
