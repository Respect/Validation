<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Dominick Johnson
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class MinTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_by_default(): void
    {
        $exception = self::catch(fn() => v::min(v::equals(1))->assert([2, 3]));

        self::assertSame('The minimum of `[2, 3]` must be equal to 1', $exception->getMessage());
        self::assertSame('- The minimum of `[2, 3]` must be equal to 1', $exception->getFullMessage());
        self::assertSame(['minEquals' => 'The minimum of `[2, 3]` must be equal to 1'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::min(v::equals(1)))->assert([1, 2, 3]));

        self::assertSame('The minimum of `[1, 2, 3]` must not be equal to 1', $exception->getMessage());
        self::assertSame('- The minimum of `[1, 2, 3]` must not be equal to 1', $exception->getFullMessage());
        self::assertSame(
            ['notMinEquals' => 'The minimum of `[1, 2, 3]` must not be equal to 1'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_template(): void
    {
        $exception = self::catch(fn() => v::min(v::equals(1))->assert([2, 3], 'That did not go as planned'));

        self::assertSame('That did not go as planned', $exception->getMessage());
        self::assertSame('- That did not go as planned', $exception->getFullMessage());
        self::assertSame(['minEquals' => 'That did not go as planned'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_name(): void
    {
        $exception = self::catch(fn() => v::named('Options', v::min(v::equals(1)))->assert([2, 3]));

        self::assertSame('The minimum of Options must be equal to 1', $exception->getMessage());
        self::assertSame('- The minimum of Options must be equal to 1', $exception->getFullMessage());
        self::assertSame(['minEquals' => 'The minimum of Options must be equal to 1'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_chained_wrapped_rule(): void
    {
        $exception = self::catch(fn() => v::min(v::between(5, 7)->odd())->assert([2, 3, 4]));

        self::assertSame('The minimum of `[2, 3, 4]` must be between 5 and 7', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `[2, 3, 4]` must pass all the rules
              - The minimum of `[2, 3, 4]` must be between 5 and 7
              - The minimum of `[2, 3, 4]` must be an odd number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`[2, 3, 4]` must pass all the rules',
                'minBetween' => 'The minimum of `[2, 3, 4]` must be between 5 and 7',
                'minOdd' => 'The minimum of `[2, 3, 4]` must be an odd number',
            ],
            $exception->getMessages(),
        );
    }
}
