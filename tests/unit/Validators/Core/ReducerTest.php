<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators\Core;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Respect\Validation\Test\Validators\Stub;
use Respect\Validation\Validators\AllOf;

#[CoversClass(Reducer::class)]
final class ReducerTest extends TestCase
{
    #[Test]
    public function should_wrap_the_single_rule(): void
    {
        $validator = Stub::any(1);

        $reducer = new Reducer($validator);
        $result = $reducer->evaluate(null);

        self::assertSame($validator, $result->validator);
    }

    #[Test]
    public function should_wrap_when_there_are_multiple_validators(): void
    {
        $validator1 = Stub::any(1);
        $validator2 = Stub::any(1);
        $validator3 = Stub::any(1);

        $reducer = new Reducer($validator1, $validator2, $validator3);
        $result = $reducer->evaluate(null);

        self::assertEquals(new AllOf($validator1, $validator2, $validator3), $result->validator);
    }
}
