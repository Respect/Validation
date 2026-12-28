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

final class FalsyTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_falsy_is_invalid(): void
    {
        $exception = self::catch(fn() => v::falsy()->assert('non-falsy'));

        self::assertSame(
            '"non-falsy" must be falsy',
            $exception->getMessage(),
        );
        self::assertSame(
            '- "non-falsy" must be falsy',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['falsy' => '"non-falsy" must be falsy'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_falsy_is_valid_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::falsy())->assert(null));

        self::assertSame(
            '`null` must not be falsy',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `null` must not be falsy',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notFalsy' => '`null` must not be falsy'],
            $exception->getMessages(),
        );
    }
}
