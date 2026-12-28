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
use stdClass;

final class StringValTest extends TestCase
{
    #[Test]
    public function should_render_message_when_string_val_is_invalid(): void
    {
        self::assertSame(
            '`[]` must be a string',
            self::catch(fn() => v::stringVal()->assert([]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_string_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '`true` must not be a string',
            self::catch(fn() => v::not(v::stringVal())->assert(true))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_string_val_is_invalid(): void
    {
        self::assertSame(
            '- `stdClass {}` must be a string',
            self::catch(fn() => v::stringVal()->assert(new stdClass()))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_string_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 42 must not be a string',
            self::catch(fn() => v::not(v::stringVal())->assert(42))->getFullMessage(),
        );
    }
}
