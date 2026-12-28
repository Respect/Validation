<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder;

final class DoNotRelyOnNestedValidationExceptionInterfaceForCheckTest extends TestCase
{
    #[Test]
    public function should_render_message_when_check_fails_in_a_chain(): void
    {
        self::assertSame(
            '"really messed up screen#name" must consist only of letters (a-z), digits (0-9), or "__"',
            self::catch(fn() => ValidatorBuilder::alnum('__')->lengthBetween(1, 15)->notSpaced()->assert('really messed up screen#name'))->getMessage(),
        );
    }
}
