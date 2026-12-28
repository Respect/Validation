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

final class NullTypeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_null_type_is_invalid(): void
    {
        self::assertSame(
            '"" must be null',
            self::catch(fn() => v::nullType()->assert(''))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_null_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`null` must not be null',
            self::catch(fn() => v::not(v::nullType())->assert(null))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_null_type_is_invalid(): void
    {
        self::assertSame(
            '- `false` must be null',
            self::catch(fn() => v::nullType()->assert(false))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_null_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `null` must not be null',
            self::catch(fn() => v::not(v::nullType())->assert(null))->getFullMessage(),
        );
    }
}
