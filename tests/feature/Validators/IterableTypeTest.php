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

final class IterableTypeTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_iterable_type_is_invalid(): void
    {
        $exception = self::catch(fn() => v::iterableType()->assert(null));

        self::assertSame('`null` must be iterable', $exception->getMessage());
        self::assertSame('- `null` must be iterable', $exception->getFullMessage());
        self::assertSame(['iterableType' => '`null` must be iterable'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_iterable_type_is_valid_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::iterableType())->assert([1, 2, 3]));

        self::assertSame('`[1, 2, 3]` must not iterable', $exception->getMessage());
        self::assertSame('- `[1, 2, 3]` must not iterable', $exception->getFullMessage());
        self::assertSame(['notIterableType' => '`[1, 2, 3]` must not iterable'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_iterable_type_is_invalid_with_template(): void
    {
        $exception = self::catch(fn() => v::iterableType()->assert(null, 'Not an iterable at all'));

        self::assertSame('Not an iterable at all', $exception->getMessage());
        self::assertSame('- Not an iterable at all', $exception->getFullMessage());
        self::assertSame(['iterableType' => 'Not an iterable at all'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_iterable_type_is_invalid_with_name(): void
    {
        $exception = self::catch(fn() => v::named('Options', v::iterableType())->assert(null));

        self::assertSame('Options must be iterable', $exception->getMessage());
        self::assertSame('- Options must be iterable', $exception->getFullMessage());
        self::assertSame(['iterableType' => 'Options must be iterable'], $exception->getMessages());
    }
}
