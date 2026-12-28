<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators\Core;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Test\Validators\Core\ConcreteWrapper;
use Respect\Validation\Test\Validators\Stub;

#[Group('core')]
#[CoversClass(Wrapper::class)]
final class WrapperTest extends TestCase
{
    #[Test]
    public function should_evaluate_using_the_wrapped_validator(): void
    {
        $wrapped = Stub::pass(2);

        $wrapper = new ConcreteWrapper($wrapped);

        $input = 'Whatever';

        self::assertEquals($wrapped->evaluate($input), $wrapper->evaluate($input));
    }
}
