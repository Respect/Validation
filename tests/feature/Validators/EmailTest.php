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

final class EmailTest extends TestCase
{
    #[Test]
    public function should_render_message_when_email_is_invalid(): void
    {
        self::assertSame(
            '"batman" must be an email address',
            self::catch(fn() => v::email()->assert('batman'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_email_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"bruce.wayne@gothancity.com" must not be an email address',
            self::catch(fn() => v::not(v::email())->assert('bruce.wayne@gothancity.com'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_email_is_invalid(): void
    {
        self::assertSame(
            '- "bruce wayne" must be an email address',
            self::catch(fn() => v::email()->assert('bruce wayne'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_email_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "iambatman@gothancity.com" must not be an email address',
            self::catch(fn() => v::not(v::email())->assert('iambatman@gothancity.com'))->getFullMessage(),
        );
    }
}
