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

final class BetweenExclusiveTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_between_exclusive_is_invalid(): void
    {
        $exception = self::catch(fn() => v::betweenExclusive(1, 10)->assert(12));

        self::assertSame('12 must be greater than 1 and less than 10', $exception->getMessage());
        self::assertSame('- 12 must be greater than 1 and less than 10', $exception->getFullMessage());
        self::assertSame(
            ['betweenExclusive' => '12 must be greater than 1 and less than 10'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_between_exclusive_is_valid_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::betweenExclusive(1, 10))->assert(5));

        self::assertSame('5 must not be greater than 1 or less than 10', $exception->getMessage());
        self::assertSame('- 5 must not be greater than 1 or less than 10', $exception->getFullMessage());
        self::assertSame(
            ['notBetweenExclusive' => '5 must not be greater than 1 or less than 10'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_between_exclusive_has_a_template(): void
    {
        $exception = self::catch(
            fn() => v::templated('Bewildered bees buzzed between blooming begonias', v::betweenExclusive(1, 10))->assert(12),
        );

        self::assertSame('Bewildered bees buzzed between blooming begonias', $exception->getMessage());
        self::assertSame('- Bewildered bees buzzed between blooming begonias', $exception->getFullMessage());
        self::assertSame(
            ['betweenExclusive' => 'Bewildered bees buzzed between blooming begonias'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_between_exclusive_has_a_name(): void
    {
        $exception = self::catch(fn() => v::named('Range', v::betweenExclusive(1, 10))->assert(10));

        self::assertSame('Range must be greater than 1 and less than 10', $exception->getMessage());
        self::assertSame('- Range must be greater than 1 and less than 10', $exception->getFullMessage());
        self::assertSame(
            ['betweenExclusive' => 'Range must be greater than 1 and less than 10'],
            $exception->getMessages(),
        );
    }
}
