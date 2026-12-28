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

final class BlankTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_blank_is_invalid(): void
    {
        $exception = self::catch(fn() => v::blank()->assert(1));

        self::assertSame('1 must be blank', $exception->getMessage());
        self::assertSame('- 1 must be blank', $exception->getFullMessage());
        self::assertSame(['blank' => '1 must be blank'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_blank_is_valid_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::blank())->assert(null));

        self::assertSame('`null` must not be blank', $exception->getMessage());
        self::assertSame('- `null` must not be blank', $exception->getFullMessage());
        self::assertSame(['notBlank' => '`null` must not be blank'], $exception->getMessages());
    }
}
