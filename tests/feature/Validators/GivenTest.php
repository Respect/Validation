<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class GivenTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_given_condition_matches_and_then_fails(): void
    {
        $exception = self::catch(fn() => v::given(v::intVal(), v::positive())->assert(-1));

        self::assertSame('-1 must be a positive number', $exception->getMessage());
        self::assertSame('- -1 must be a positive number', $exception->getFullMessage());
        self::assertSame(['positive' => '-1 must be a positive number'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_given_condition_matches_and_then_fails_with_single_template(): void
    {
        $exception = self::catch(fn() => v::given(v::intVal(), v::positive())->assert(-1, 'That did not go as planned'));

        self::assertSame('That did not go as planned', $exception->getMessage());
        self::assertSame('- That did not go as planned', $exception->getFullMessage());
        self::assertSame(['positive' => 'That did not go as planned'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_given_condition_matches_and_then_fails_with_array_template(): void
    {
        $exception = self::catch(fn() => v::given(v::intVal(), v::positive())->assert(-1, ['positive' => 'Not a positive number']));

        self::assertSame('Not a positive number', $exception->getMessage());
        self::assertSame('- Not a positive number', $exception->getFullMessage());
        self::assertSame(['positive' => 'Not a positive number'], $exception->getMessages());
    }
}
