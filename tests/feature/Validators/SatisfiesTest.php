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

final class SatisfiesTest extends TestCase
{
    #[Test]
    public function should_render_message_when_satisfies_is_invalid(): void
    {
        self::assertSame(
            '`[]` must be valid',
            self::catch(fn() => v::satisfies('is_string')->assert([]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_satisfies_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"foo" must not be valid',
            self::catch(fn() => v::not(v::satisfies('is_string'))->assert('foo'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_satisfies_is_invalid(): void
    {
        self::assertSame(
            '- `true` must be valid',
            self::catch(fn() => v::satisfies('is_string')->assert(true))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_satisfies_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "foo" must not be valid',
            self::catch(fn() => v::not(v::satisfies('is_string'))->assert('foo'))->getFullMessage(),
        );
    }
}
