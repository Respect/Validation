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

final class UniqueTest extends TestCase
{
    #[Test]
    public function should_render_message_when_unique_is_invalid(): void
    {
        self::assertSame(
            '`[1, 2, 2, 3]` must not contain duplicates',
            self::catch(fn() => v::unique()->assert([1, 2, 2, 3]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_unique_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`[1, 2, 3, 4]` must contain duplicates',
            self::catch(fn() => v::not(v::unique())->assert([1, 2, 3, 4]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_unique_is_invalid(): void
    {
        self::assertSame(
            '- "test" must not contain duplicates',
            self::catch(fn() => v::unique()->assert('test'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_unique_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `["a", "b", "c"]` must contain duplicates',
            self::catch(fn() => v::not(v::unique())->assert(['a', 'b', 'c']))->getFullMessage(),
        );
    }
}
