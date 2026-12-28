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

final class SpacedTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_with_default_template(): void
    {
        $exception = self::catch(fn() => v::spaced()->assert('word'));

        self::assertSame('"word" must contain at least one whitespace', $exception->getMessage());
        self::assertSame('- "word" must contain at least one whitespace', $exception->getFullMessage());
        self::assertSame(['spaced' => '"word" must contain at least one whitespace'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_inverted_template(): void
    {
        $exception = self::catch(fn() => v::not(v::spaced())->assert('two words'));

        self::assertSame('"two words" must not contain whitespace', $exception->getMessage());
        self::assertSame('- "two words" must not contain whitespace', $exception->getFullMessage());
        self::assertSame(['notSpaced' => '"two words" must not contain whitespace'], $exception->getMessages());
    }
}
