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

final class AllTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_all_is_invalid(): void
    {
        $exception = self::catch(fn() => v::all(v::intType())->assert([1, 2, '3']));

        self::assertSame('Every item in `[1, 2, "3"]` must be an integer', $exception->getMessage());
        self::assertSame('- Every item in `[1, 2, "3"]` must be an integer', $exception->getFullMessage());
        self::assertSame(
            ['allIntType' => 'Every item in `[1, 2, "3"]` must be an integer'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_all_is_valid_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::all(v::intType()))->assert([1, 2, 3]));

        self::assertSame('Every item in `[1, 2, 3]` must not be an integer', $exception->getMessage());
        self::assertSame('- Every item in `[1, 2, 3]` must not be an integer', $exception->getFullMessage());
        self::assertSame(
            ['notAllIntType' => 'Every item in `[1, 2, 3]` must not be an integer'],
            $exception->getMessages(),
        );
    }
}
