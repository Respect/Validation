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

final class FloatvalTest extends TestCase
{
    #[Test]
    public function should_render_message_when_float_val_is_invalid(): void
    {
        self::assertSame(
            '"a" must be a floating-point number',
            self::catch(fn() => v::floatVal()->assert('a'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_float_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '165.0 must not be a floating-point number',
            self::catch(fn() => v::not(v::floatVal())->assert(165.0))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_float_val_is_invalid(): void
    {
        self::assertSame(
            '- "a" must be a floating-point number',
            self::catch(fn() => v::floatVal()->assert('a'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_float_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "165.7" must not be a floating-point number',
            self::catch(fn() => v::not(v::floatVal())->assert('165.7'))->getFullMessage(),
        );
    }
}
