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

final class NotWithRecursionTest extends TestCase
{
    #[Test]
    public function should_render_message_when_not_is_used_with_recursion(): void
    {
        self::assertSame(
            '2 must not be an integer',
            self::catch(function (): void {
                $validator = v::not(
                    v::not(
                        v::not(
                            v::not(
                                v::not(
                                    v::intVal()->positive(),
                                ),
                            ),
                        ),
                    ),
                );
                $validator->assert(2);
            })->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_not_is_used_with_recursion(): void
    {
        self::assertSame(
            <<<'FULL_MESSAGE'
            - 2 must pass the rules
              - 2 must not be an integer
              - 2 must not be a positive number
            FULL_MESSAGE,
            self::catch(function (): void {
                $validator = v::not(
                    v::not(
                        v::not(
                            v::not(
                                v::not(
                                    v::intVal()->positive(),
                                ),
                            ),
                        ),
                    ),
                );
                $validator->assert(2);
            })->getFullMessage(),
        );
    }
}
