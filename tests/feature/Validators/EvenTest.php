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

final class EvenTest extends TestCase
{
    #[Test]
    public function should_render_message_when_even_is_invalid(): void
    {
        self::assertSame(
            '-1 must be an even number',
            self::catch(fn() => v::even()->assert(-1))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_even_is_invalid(): void
    {
        self::assertSame(
            '- 5 must be an even number',
            self::catch(fn() => v::even()->assert(5))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_even_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '6 must be an odd number',
            self::catch(fn() => v::not(v::even())->assert(6))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_even_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 8 must be an odd number',
            self::catch(fn() => v::not(v::even())->assert(8))->getFullMessage(),
        );
    }
}
