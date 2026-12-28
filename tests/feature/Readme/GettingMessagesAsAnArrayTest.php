<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Readme;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class GettingMessagesAsAnArrayTest extends TestCase
{
    #[Test]
    public function should_render_the_messages_as_an_array_when_the_rules_are_chained(): void
    {
        $validator = v::alnum()->notSpaced()->lengthBetween(1, 15);

        $exception = self::catch(fn() => $validator->assert('really messed up screen#name'));

        self::assertSame([
            '__root__' => '"really messed up screen#name" must pass all the rules',
            'alnum' => '"really messed up screen#name" must consist only of letters (a-z) and digits (0-9)',
            'notSpaced' => '"really messed up screen#name" must not contain whitespace',
            'lengthBetween' => 'The length of "really messed up screen#name" must be between 1 and 15',
        ], $exception->getMessages());
    }
}
