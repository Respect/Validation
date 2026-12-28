<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Issues;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class Issue446Test extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_a_key_has_an_invalid_length(): void
    {
        $validator = v::init()
            ->key('name', v::lengthBetween(2, 32))
            ->key('email', v::email());

        $input = [
            'name' => 'w',
            'email' => 'hello@hello.com',
        ];

        $exception = self::catch(fn() => $validator->assert($input));

        self::assertSame('The length of `.name` must be between 2 and 32', $exception->getMessage());
        self::assertSame('- The length of `.name` must be between 2 and 32', $exception->getFullMessage());
        self::assertSame(['name' => 'The length of `.name` must be between 2 and 32'], $exception->getMessages());
    }
}
