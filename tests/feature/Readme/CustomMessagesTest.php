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

final class CustomMessagesTest extends TestCase
{
    #[Test]
    public function should_render_custom_messages_when_the_rules_are_chained(): void
    {
        $validator = v::alnum()
            ->notSpaced()
            ->length(v::between(1, 15));

        $customMessages = [
            'alnum' => '{{subject}} must contain only letters and digits',
            'notSpaced' => '{{subject}} cannot contain spaces',
            'length' => '{{subject}} must not have more than 15 chars',
        ];

        $exception = self::catch(fn() => $validator->assert('really messed up screen#name', $customMessages));

        self::assertSame([
            '__root__' => '"really messed up screen#name" must pass all the rules',
            'alnum' => '"really messed up screen#name" must contain only letters and digits',
            'notSpaced' => '"really messed up screen#name" cannot contain spaces',
            'lengthBetween' => 'The length of "really messed up screen#name" must be between 1 and 15',
        ], $exception->getMessages());
    }
}
