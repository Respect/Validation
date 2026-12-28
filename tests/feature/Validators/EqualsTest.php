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

final class EqualsTest extends TestCase
{
    #[Test]
    public function should_render_message_when_equals_is_invalid(): void
    {
        self::assertSame(
            '321 must be equal to 123',
            self::catch(fn() => v::equals(123)->assert(321))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_equals_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '321 must not be equal to 321',
            self::catch(fn() => v::not(v::equals(321))->assert(321))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_equals_is_invalid(): void
    {
        self::assertSame(
            '- 321 must be equal to 123',
            self::catch(fn() => v::equals(123)->assert(321))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_equals_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 321 must not be equal to 321',
            self::catch(fn() => v::not(v::equals(321))->assert(321))->getFullMessage(),
        );
    }
}
