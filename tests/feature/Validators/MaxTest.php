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

final class MaxTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_the_input_is_not_iterable(): void
    {
        $exception = self::catch(fn() => v::max(v::negative())->assert(null));

        self::assertSame('`null` must be iterable', $exception->getMessage());
        self::assertSame('- `null` must be iterable', $exception->getFullMessage());
        self::assertSame(['max' => '`null` must be iterable'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_by_default(): void
    {
        $exception = self::catch(fn() => v::max(v::negative())->assert([1, 2, 3]));

        self::assertSame('The maximum of `[1, 2, 3]` must be a negative number', $exception->getMessage());
        self::assertSame('- The maximum of `[1, 2, 3]` must be a negative number', $exception->getFullMessage());
        self::assertSame(
            ['maxNegative' => 'The maximum of `[1, 2, 3]` must be a negative number'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::max(v::negative()))->assert([-3, -2, -1]));

        self::assertSame('The maximum of `[-3, -2, -1]` must not be a negative number', $exception->getMessage());
        self::assertSame('- The maximum of `[-3, -2, -1]` must not be a negative number', $exception->getFullMessage());
        self::assertSame(
            ['notMaxNegative' => 'The maximum of `[-3, -2, -1]` must not be a negative number'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_wrapped_name_by_default(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::max(v::named('Wrapped', v::negative())))->assert([1, 2, 3]),
        );

        self::assertSame('The maximum of Wrapped must be a negative number', $exception->getMessage());
        self::assertSame('- The maximum of Wrapped must be a negative number', $exception->getFullMessage());
        self::assertSame(['maxNegative' => 'The maximum of Wrapped must be a negative number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name_by_default(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::max(v::negative()))->assert([1, 2, 3]),
        );

        self::assertSame('The maximum of Wrapper must be a negative number', $exception->getMessage());
        self::assertSame('- The maximum of Wrapper must be a negative number', $exception->getFullMessage());
        self::assertSame(['maxNegative' => 'The maximum of Wrapper must be a negative number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapped_name_when_inverted(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::not(v::max(v::named('Wrapped', v::negative()))))->assert([-3, -2, -1]),
        );

        self::assertSame('The maximum of Wrapped must not be a negative number', $exception->getMessage());
        self::assertSame('- The maximum of Wrapped must not be a negative number', $exception->getFullMessage());
        self::assertSame(
            ['notMaxNegative' => 'The maximum of Wrapped must not be a negative number'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name_when_inverted(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::not(v::max(v::negative())))->assert([-3, -2, -1]),
        );

        self::assertSame('The maximum of Wrapper must not be a negative number', $exception->getMessage());
        self::assertSame('- The maximum of Wrapper must not be a negative number', $exception->getFullMessage());
        self::assertSame(
            ['notMaxNegative' => 'The maximum of Wrapper must not be a negative number'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_template_by_default(): void
    {
        $exception = self::catch(
            fn() => v::max(v::negative())->assert([1, 2, 3], 'The maximum of the value is not what we expect'),
        );

        self::assertSame('The maximum of the value is not what we expect', $exception->getMessage());
        self::assertSame('- The maximum of the value is not what we expect', $exception->getFullMessage());
        self::assertSame(
            ['maxNegative' => 'The maximum of the value is not what we expect'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_chained_wrapped_rule(): void
    {
        $exception = self::catch(fn() => v::max(v::between(5, 7)->odd())->assert([1, 2, 3, 4]));

        self::assertSame('The maximum of `[1, 2, 3, 4]` must be between 5 and 7', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `[1, 2, 3, 4]` must pass all the rules
              - The maximum of `[1, 2, 3, 4]` must be between 5 and 7
              - The maximum of `[1, 2, 3, 4]` must be an odd number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`[1, 2, 3, 4]` must pass all the rules',
                'maxBetween' => 'The maximum of `[1, 2, 3, 4]` must be between 5 and 7',
                'maxOdd' => 'The maximum of `[1, 2, 3, 4]` must be an odd number',
            ],
            $exception->getMessages(),
        );
    }
}
