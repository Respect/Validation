<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class ContainsCountTest extends TestCase
{
    #[Test]
    public function should_render_message_when_contains_count_is_invalid(): void
    {
        self::assertSame(
            '"bar" must contain "foo" 2 time(s)',
            self::catch(fn() => v::containsCount('foo', 2)->assert('bar'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_contains_count_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"foo bar foo" must not contain "foo" 2 time(s)',
            self::catch(fn() => v::not(v::containsCount('foo', 2))->assert('foo bar foo'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_contains_count_is_invalid(): void
    {
        self::assertSame(
            '- `["foo"]` must contain "foo" 2 time(s)',
            self::catch(fn() => v::containsCount('foo', 2)->assert(['foo']))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_contains_count_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `["foo", "bar"]` must not contain "foo" only once',
            self::catch(fn() => v::not(v::containsCount('foo', 1))->assert(['foo', 'bar']))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_contains_count_is_invalid_with_a_single_occurrence(): void
    {
        self::assertSame(
            '- `["foo", "foo"]` must contain "foo" only once',
            self::catch(fn() => v::containsCount('foo', 1)->assert(['foo', 'foo']))->getFullMessage(),
        );
    }
}
