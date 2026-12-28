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

final class CallableTypeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_callable_type_is_invalid(): void
    {
        self::assertSame(
            '`[]` must be a callable function',
            self::catch(fn() => v::callableType()->assert([]))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_callable_type_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"trim" must not be a callable function',
            self::catch(fn() => v::not(v::callableType())->assert('trim'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_callable_type_is_invalid(): void
    {
        self::assertSame(
            '- `true` must be a callable function',
            self::catch(fn() => v::callableType()->assert(true))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_callable_type_is_valid_on_negated_rule(): void
    {
        $callable = function (): void {
            // Do nothing
        };

        self::assertSame(
            '- `Closure { fn(): void }` must not be a callable function',
            self::catch(fn() => v::not(v::callableType())->assert($callable))->getFullMessage(),
        );
    }
}
