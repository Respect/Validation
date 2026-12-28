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

final class FalseValTest extends TestCase
{
    #[Test]
    public function should_render_message_when_false_val_is_invalid(): void
    {
        self::assertSame(
            '`true` must evaluate to `false`',
            self::catch(fn() => v::falseVal()->assert(true))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_false_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"false" must not evaluate to `false`',
            self::catch(fn() => v::not(v::falseVal())->assert('false'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_false_val_is_invalid(): void
    {
        self::assertSame(
            '- 1 must evaluate to `false`',
            self::catch(fn() => v::falseVal()->assert(1))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_false_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 0 must not evaluate to `false`',
            self::catch(fn() => v::not(v::falseVal())->assert(0))->getFullMessage(),
        );
    }
}
