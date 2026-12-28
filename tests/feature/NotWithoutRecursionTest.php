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
use Respect\Validation\ValidatorBuilder as v;

final class NotWithoutRecursionTest extends TestCase
{
    #[Test]
    public function should_render_message_when_negated_validator_is_created_without_recursion(): void
    {
        self::assertSame(
            '2 must not be an integer',
            self::catch(function (): void {
                $validator = v::not(v::intVal()->positive());
                $validator->assert(2);
            })->getMessage(),
        );
    }
}
