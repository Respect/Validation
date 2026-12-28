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

final class NegativeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_negative_is_invalid(): void
    {
        self::assertSame(
            '16 must be a negative number',
            self::catch(fn() => v::negative()->assert(16))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_negative_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '-10 must not be a negative number',
            self::catch(fn() => v::not(v::negative())->assert(-10))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_negative_is_invalid(): void
    {
        self::assertSame(
            '- "a" must be a negative number',
            self::catch(fn() => v::negative()->assert('a'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_negative_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "-144" must not be a negative number',
            self::catch(fn() => v::not(v::negative())->assert('-144'))->getFullMessage(),
        );
    }
}
