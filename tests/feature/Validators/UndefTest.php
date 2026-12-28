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

final class UndefTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_with_default_template(): void
    {
        $exception = self::catch(fn() => v::undef()->assert(false));

        self::assertSame('`false` must be undefined', $exception->getMessage());
        self::assertSame('- `false` must be undefined', $exception->getFullMessage());
        self::assertSame(['undef' => '`false` must be undefined'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_inverted_template(): void
    {
        $exception = self::catch(fn() => v::not(v::undef())->assert(null));

        self::assertSame('`null` must be defined', $exception->getMessage());
        self::assertSame('- `null` must be defined', $exception->getFullMessage());
        self::assertSame(['notUndef' => '`null` must be defined'], $exception->getMessages());
    }
}
