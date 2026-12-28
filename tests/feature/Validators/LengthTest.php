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

final class LengthTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_by_default(): void
    {
        $exception = self::catch(fn() => v::length(v::equals(3))->assert('tulip'));

        self::assertSame('The length of "tulip" must be equal to 3', $exception->getMessage());
        self::assertSame('- The length of "tulip" must be equal to 3', $exception->getFullMessage());
        self::assertSame(['lengthEquals' => 'The length of "tulip" must be equal to 3'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_wrapped_rule_is_inverted(): void
    {
        $exception = self::catch(fn() => v::length(v::not(v::equals(4)))->assert('rose'));

        self::assertSame('The length of "rose" must not be equal to 4', $exception->getMessage());
        self::assertSame('- The length of "rose" must not be equal to 4', $exception->getFullMessage());
        self::assertSame(['lengthNotEquals' => 'The length of "rose" must not be equal to 4'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_wrapper_is_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::length(v::equals(4)))->assert('fern'));

        self::assertSame('The length of "fern" must not be equal to 4', $exception->getMessage());
        self::assertSame('- The length of "fern" must not be equal to 4', $exception->getFullMessage());
        self::assertSame(['notLengthEquals' => 'The length of "fern" must not be equal to 4'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_template(): void
    {
        $exception = self::catch(fn() => v::length(v::equals(3))->assert('azalea', 'This is a template'));

        self::assertSame('This is a template', $exception->getMessage());
        self::assertSame('- This is a template', $exception->getFullMessage());
        self::assertSame(['lengthEquals' => 'This is a template'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name(): void
    {
        $exception = self::catch(fn() => v::named('Cactus', v::length(v::equals(3)))->assert('peyote'));

        self::assertSame('The length of Cactus must be equal to 3', $exception->getMessage());
        self::assertSame('- The length of Cactus must be equal to 3', $exception->getFullMessage());
        self::assertSame(['lengthEquals' => 'The length of Cactus must be equal to 3'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_chained_wrapped_rule(): void
    {
        $exception = self::catch(fn() => v::length(v::between(5, 7)->odd())->assert([]));

        self::assertSame('The length of `[]` must be between 5 and 7', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - `[]` must pass all the rules
              - The length of `[]` must be between 5 and 7
              - The length of `[]` must be an odd number
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => '`[]` must pass all the rules',
                'lengthBetween' => 'The length of `[]` must be between 5 and 7',
                'lengthOdd' => 'The length of `[]` must be an odd number',
            ],
            $exception->getMessages(),
        );
    }
}
