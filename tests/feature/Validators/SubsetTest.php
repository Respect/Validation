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

final class SubsetTest extends TestCase
{
    #[Test]
    public function should_render_message_when_subset_is_invalid(): void
    {
        self::assertSame(
            '`[1, 2, 3]` must be subset of `[1, 2]`',
            self::catch(fn() => v::subset([1, 2])->assert([1, 2, 3]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_subset_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`[1, 2]` must not be subset of `[1, 2, 3]`',
            self::catch(fn() => v::not(v::subset([1, 2, 3]))->assert([1, 2]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_subset_is_invalid(): void
    {
        self::assertSame(
            '- `["B", "C"]` must be subset of `["A", "B"]`',
            self::catch(fn() => v::subset(['A', 'B'])->assert(['B', 'C']))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_subset_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `["A"]` must not be subset of `["A"]`',
            self::catch(fn() => v::not(v::subset(['A']))->assert(['A']))->getFullMessage(),
        );
    }
}
