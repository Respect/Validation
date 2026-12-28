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

final class BoolValTest extends TestCase
{
    #[Test]
    public function should_render_message_when_bool_val_is_invalid(): void
    {
        self::assertSame(
            '"ok" must be a boolean',
            self::catch(fn() => v::boolVal()->assert('ok'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_bool_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"yes" must not be a boolean',
            self::catch(fn() => v::not(v::boolVal())->assert('yes'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_bool_val_is_invalid(): void
    {
        self::assertSame(
            '- "yep" must be a boolean',
            self::catch(fn() => v::boolVal()->assert('yep'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_bool_val_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "on" must not be a boolean',
            self::catch(fn() => v::not(v::boolVal())->assert('on'))->getFullMessage(),
        );
    }
}
