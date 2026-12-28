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

final class NumericValTest extends TestCase
{
    #[Test]
    public function should_render_message_when_numeric_val_is_invalid(): void
    {
        self::assertSame(
            '"a" must be numeric',
            self::catch(fn() => v::numericVal()->assert('a'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_numeric_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"1" must not be numeric',
            self::catch(fn() => v::not(v::numericVal())->assert('1'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_numeric_val_is_invalid(): void
    {
        self::assertSame(
            '- "a" must be numeric',
            self::catch(fn() => v::numericVal()->assert('a'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_numeric_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "1" must not be numeric',
            self::catch(fn() => v::not(v::numericVal())->assert('1'))->getFullMessage(),
        );
    }
}
