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

final class TrueValTest extends TestCase
{
    #[Test]
    public function should_render_message_when_true_val_is_invalid(): void
    {
        self::assertSame(
            '`false` must evaluate to `true`',
            self::catch(fn() => v::trueVal()->assert(false))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_true_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '1 must not evaluate to `true`',
            self::catch(fn() => v::not(v::trueVal())->assert(1))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_true_val_is_invalid(): void
    {
        self::assertSame(
            '- 0 must evaluate to `true`',
            self::catch(fn() => v::trueVal()->assert(0))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_true_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "true" must not evaluate to `true`',
            self::catch(fn() => v::not(v::trueVal())->assert('true'))->getFullMessage(),
        );
    }
}
