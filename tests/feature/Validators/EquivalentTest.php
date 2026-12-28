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

final class EquivalentTest extends TestCase
{
    #[Test]
    public function should_render_message_when_equivalent_is_invalid(): void
    {
        self::assertSame(
            '`false` must be equivalent to `true`',
            self::catch(fn() => v::equivalent(true)->assert(false))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_equivalent_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"someThing" must not be equivalent to "Something"',
            self::catch(fn() => v::not(v::equivalent('Something'))->assert('someThing'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_equivalent_is_invalid(): void
    {
        self::assertSame(
            '- "true" must be equivalent to 123',
            self::catch(fn() => v::equivalent(123)->assert('true'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_equivalent_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 1 must not be equivalent to `true`',
            self::catch(fn() => v::not(v::equivalent(true))->assert(1))->getFullMessage(),
        );
    }
}
