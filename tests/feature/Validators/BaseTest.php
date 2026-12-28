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

final class BaseTest extends TestCase
{
    #[Test]
    public function should_render_message_when_base_is_invalid(): void
    {
        self::assertSame(
            '"Z01xSsg5675hic20dj" must be a number in base 61',
            self::catch(fn() => v::base(61)->assert('Z01xSsg5675hic20dj'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_base_is_invalid(): void
    {
        self::assertSame(
            '- "" must be a number in base 2',
            self::catch(fn() => v::base(2)->assert(''))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_base_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"011010001" must not be a number in base 2',
            self::catch(fn() => v::not(v::base(2))->assert('011010001'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_base_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "011010001" must not be a number in base 2',
            self::catch(fn() => v::not(v::base(2))->assert('011010001'))->getFullMessage(),
        );
    }
}
