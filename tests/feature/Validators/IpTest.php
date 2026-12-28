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

final class IpTest extends TestCase
{
    #[Test]
    public function should_render_message_when_ip_is_invalid(): void
    {
        self::assertSame(
            '"257.0.0.1" must be an IP address',
            self::catch(fn() => v::ip()->assert('257.0.0.1'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_ip_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"127.0.0.1" must not be an IP address',
            self::catch(fn() => v::not(v::ip())->assert('127.0.0.1'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_ip_is_invalid_within_range(): void
    {
        self::assertSame(
            '"127.0.0.1" must be an IP address in the 127.0.1.0-127.0.1.255 range',
            self::catch(fn() => v::ip('127.0.1.*')->assert('127.0.0.1'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_ip_is_valid_on_negated_rule_within_range(): void
    {
        self::assertSame(
            '"127.0.1.1" must not be an IP address in the 127.0.1.0-127.0.1.255 range',
            self::catch(fn() => v::not(v::ip('127.0.1.*'))->assert('127.0.1.1'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_ip_is_invalid(): void
    {
        self::assertSame(
            '- "257.0.0.1" must be an IP address',
            self::catch(fn() => v::ip()->assert('257.0.0.1'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_ip_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "127.0.0.1" must not be an IP address',
            self::catch(fn() => v::not(v::ip())->assert('127.0.0.1'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_ip_is_invalid_within_range(): void
    {
        self::assertSame(
            '- "127.0.0.1" must be an IP address in the 127.0.1.0-127.0.1.255 range',
            self::catch(fn() => v::ip('127.0.1.*')->assert('127.0.0.1'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_ip_is_valid_on_negated_rule_within_range(): void
    {
        self::assertSame(
            '- "127.0.1.1" must not be an IP address in the 127.0.1.0-127.0.1.255 range',
            self::catch(fn() => v::not(v::ip('127.0.1.*'))->assert('127.0.1.1'))->getFullMessage(),
        );
    }
}
