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

final class SortedTest extends TestCase
{
    #[Test]
    public function should_render_message_when_sorted_in_ascending_order_is_invalid(): void
    {
        self::assertSame(
            '`[1, 3, 2]` must be sorted in ascending order',
            self::catch(fn() => v::sorted('ASC')->assert([1, 3, 2]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_sorted_in_descending_order_is_invalid(): void
    {
        self::assertSame(
            '`[1, 2, 3]` must be sorted in descending order',
            self::catch(fn() => v::sorted('DESC')->assert([1, 2, 3]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_sorted_in_ascending_order_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`[1, 2, 3]` must not be sorted in ascending order',
            self::catch(fn() => v::not(v::sorted('ASC'))->assert([1, 2, 3]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_sorted_in_descending_order_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`[3, 2, 1]` must not be sorted in descending order',
            self::catch(fn() => v::not(v::sorted('DESC'))->assert([3, 2, 1]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_sorted_in_ascending_order_is_invalid(): void
    {
        self::assertSame(
            '- `[3, 2, 1]` must be sorted in ascending order',
            self::catch(fn() => v::sorted('ASC')->assert([3, 2, 1]))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_sorted_in_descending_order_is_invalid(): void
    {
        self::assertSame(
            '- `[1, 2, 3]` must be sorted in descending order',
            self::catch(fn() => v::sorted('DESC')->assert([1, 2, 3]))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_sorted_in_ascending_order_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `[1, 2, 3]` must not be sorted in ascending order',
            self::catch(fn() => v::not(v::sorted('ASC'))->assert([1, 2, 3]))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_sorted_in_descending_order_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `[3, 2, 1]` must not be sorted in descending order',
            self::catch(fn() => v::not(v::sorted('DESC'))->assert([3, 2, 1]))->getFullMessage(),
        );
    }
}
