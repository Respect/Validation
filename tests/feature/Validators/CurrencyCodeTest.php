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

final class CurrencyCodeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_currency_code_is_invalid(): void
    {
        self::assertSame(
            '"batman" must be a currency code',
            self::catch(fn() => v::currencyCode()->assert('batman'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_currency_code_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"BRL" must not be a currency code',
            self::catch(fn() => v::not(v::currencyCode())->assert('BRL'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_currency_code_is_invalid(): void
    {
        self::assertSame(
            '- "ppz" must be a currency code',
            self::catch(fn() => v::currencyCode()->assert('ppz'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_currency_code_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "GBP" must not be a currency code',
            self::catch(fn() => v::not(v::currencyCode())->assert('GBP'))->getFullMessage(),
        );
    }
}
