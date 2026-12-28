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

final class RomanTest extends TestCase
{
    #[Test]
    public function should_render_message_when_roman_is_invalid(): void
    {
        self::assertSame(
            '1234 must be a Roman numeral',
            self::catch(fn() => v::roman()->assert(1234))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_roman_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"XL" must not be a Roman numeral',
            self::catch(fn() => v::not(v::roman())->assert('XL'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_roman_is_invalid(): void
    {
        self::assertSame(
            '- "e2" must be a Roman numeral',
            self::catch(fn() => v::roman()->assert('e2'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_roman_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "IV" must not be a Roman numeral',
            self::catch(fn() => v::not(v::roman())->assert('IV'))->getFullMessage(),
        );
    }
}
