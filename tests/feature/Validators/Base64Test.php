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

final class Base64Test extends TestCase
{
    #[Test]
    public function should_render_message_when_base64_is_invalid(): void
    {
        self::assertSame(
            '"=c3VyZS4" must be a base64-encoded string',
            self::catch(fn() => v::base64()->assert('=c3VyZS4'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_base64_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"c3VyZS4=" must not be a base64-encoded string',
            self::catch(fn() => v::not(v::base64())->assert('c3VyZS4='))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_base64_is_invalid(): void
    {
        self::assertSame(
            '- "=c3VyZS4" must be a base64-encoded string',
            self::catch(fn() => v::base64()->assert('=c3VyZS4'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_base64_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "c3VyZS4=" must not be a base64-encoded string',
            self::catch(fn() => v::not(v::base64())->assert('c3VyZS4='))->getFullMessage(),
        );
    }
}
