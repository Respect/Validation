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

final class MacAddressTest extends TestCase
{
    #[Test]
    public function should_render_message_when_mac_address_is_invalid(): void
    {
        self::assertSame(
            '"00-11222:33:44:55" must be a MAC address',
            self::catch(fn() => v::macAddress()->assert('00-11222:33:44:55'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_mac_address_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"00:11:22:33:44:55" must not be a MAC address',
            self::catch(fn() => v::not(v::macAddress())->assert('00:11:22:33:44:55'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_mac_address_is_invalid(): void
    {
        self::assertSame(
            '- "90-bc-nk:1a-dd-cc" must be a MAC address',
            self::catch(fn() => v::macAddress()->assert('90-bc-nk:1a-dd-cc'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_mac_address_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "AF:0F:bd:12:44:ba" must not be a MAC address',
            self::catch(fn() => v::not(v::macAddress())->assert('AF:0F:bd:12:44:ba'))->getFullMessage(),
        );
    }
}
