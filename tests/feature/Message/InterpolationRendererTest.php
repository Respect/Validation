<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Message;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class InterpolationRendererTest extends TestCase
{
    #[Test]
    public function should_suppress_adjacent_result_concatenation_with_given_template(): void
    {
        $exception = self::catch(fn() => v::templated('Password is too short', v::lengthBetween(8, 64))->assert('hi'));

        self::assertSame('Password is too short', $exception->getMessage());
        self::assertSame('- Password is too short', $exception->getFullMessage());
        self::assertSame(['lengthBetween' => 'Password is too short'], $exception->getMessages());
    }

    #[Test]
    public function should_render_path_aware_subject_in_compound_message_for_adjacent_result(): void
    {
        $validator = v::init()->key('password', v::lengthBetween(8, 64));

        $exception = self::catch(fn() => $validator->assert(['password' => 'hi']));

        self::assertSame('The length of `.password` must be between 8 and 64', $exception->getMessage());
        self::assertSame('- The length of `.password` must be between 8 and 64', $exception->getFullMessage());
        self::assertSame(
            ['password' => 'The length of `.password` must be between 8 and 64'],
            $exception->getMessages(),
        );
    }
}
