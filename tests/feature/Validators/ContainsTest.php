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

final class ContainsTest extends TestCase
{
    #[Test]
    public function should_render_message_when_contains_is_invalid(): void
    {
        self::assertSame(
            '"bar" must contain "foo"',
            self::catch(fn() => v::contains('foo')->assert('bar'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_contains_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"fool" must not contain "foo"',
            self::catch(fn() => v::not(v::contains('foo'))->assert('fool'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_contains_is_invalid(): void
    {
        self::assertSame(
            '- `["bar"]` must contain "foo"',
            self::catch(fn() => v::contains('foo')->assert(['bar']))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_contains_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `["bar", "foo"]` must not contain "foo"',
            self::catch(fn() => v::not(v::contains('foo'))->assert(['bar', 'foo']))->getFullMessage(),
        );
    }
}
