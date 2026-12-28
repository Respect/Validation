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

final class CreditCardTest extends TestCase
{
    #[Test]
    public function should_render_message_when_credit_card_is_invalid(): void
    {
        self::assertSame(
            '3566002020360505 must be a Discover credit card number',
            self::catch(fn() => v::creditCard('Discover')->assert(3566002020360505))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_credit_card_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '4024007153361885 must not be a Visa credit card number',
            self::catch(fn() => v::not(v::creditCard('Visa'))->assert(4024007153361885))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_credit_card_is_invalid(): void
    {
        self::assertSame(
            '- 3566002020360505 must be a MasterCard credit card number',
            self::catch(fn() => v::creditCard('MasterCard')->assert(3566002020360505))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_credit_card_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- 5555444433331111 must not be a credit card number',
            self::catch(fn() => v::not(v::creditCard())->assert(5555444433331111))->getFullMessage(),
        );
    }
}
