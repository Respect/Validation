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

final class WhenTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_valid_input_uses_then(): void
    {
        $exception = self::catch(fn() => v::when(v::intVal(), v::positive(), v::notBlank())->assert(-1));

        self::assertSame('-1 must be a positive number', $exception->getMessage());
        self::assertSame('- -1 must be a positive number', $exception->getFullMessage());
        self::assertSame(['positive' => '-1 must be a positive number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_invalid_input_uses_else(): void
    {
        $exception = self::catch(fn() => v::when(v::intVal(), v::positive(), v::notBlank())->assert(''));

        self::assertSame('"" must not be blank', $exception->getMessage());
        self::assertSame('- "" must not be blank', $exception->getFullMessage());
        self::assertSame(['notBlank' => '"" must not be blank'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_valid_input_uses_then_with_single_template(): void
    {
        $exception = self::catch(
            fn() => v::when(v::intVal(), v::positive(), v::notBlank())->assert(-1, 'That did not go as planned'),
        );

        self::assertSame('That did not go as planned', $exception->getMessage());
        self::assertSame('- That did not go as planned', $exception->getFullMessage());
        self::assertSame(['positive' => 'That did not go as planned'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_invalid_input_uses_else_with_single_template(): void
    {
        $exception = self::catch(
            fn() => v::when(v::intVal(), v::positive(), v::notBlank())->assert('', 'That could have been better'),
        );

        self::assertSame('That could have been better', $exception->getMessage());
        self::assertSame('- That could have been better', $exception->getFullMessage());
        self::assertSame(['notBlank' => 'That could have been better'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_valid_input_uses_then_with_array_template(): void
    {
        $exception = self::catch(
            fn() => v::when(v::intVal(), v::positive(), v::notBlank())->assert(-1, [
                'notBlank' => '--Never shown--',
                'positive' => 'Not positive',
            ]),
        );

        self::assertSame('Not positive', $exception->getMessage());
        self::assertSame('- Not positive', $exception->getFullMessage());
        self::assertSame(['positive' => 'Not positive'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_invalid_input_uses_else_with_array_template(): void
    {
        $exception = self::catch(
            fn() => v::when(v::intVal(), v::positive(), v::notBlank())->assert('', [
                'notBlank' => 'Not empty',
                'positive' => '--Never shown--',
            ]),
        );

        self::assertSame('Not empty', $exception->getMessage());
        self::assertSame('- Not empty', $exception->getFullMessage());
        self::assertSame(['notBlank' => 'Not empty'], $exception->getMessages());
    }
}
