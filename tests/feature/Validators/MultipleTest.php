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

final class MultipleTest extends TestCase
{
    #[Test]
    public function should_render_message_when_multiple_is_invalid(): void
    {
        self::assertSame(
            '22 must be a multiple of 3',
            self::catch(fn() => v::multiple(3)->assert(22))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_multiple_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '9 must not be a multiple of 3',
            self::catch(fn() => v::not(v::multiple(3))->assert(9))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_multiple_is_invalid(): void
    {
        self::assertSame(
            '- 5 must be a multiple of 2',
            self::catch(fn() => v::multiple(2)->assert(5))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_multiple_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 25 must not be a multiple of 5',
            self::catch(fn() => v::not(v::multiple(5))->assert(25))->getFullMessage(),
        );
    }
}
