<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Andy Snell <andysnell@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Jean Pimentel <jeanfap@gmail.com>
 * SPDX-FileContributor: Rakshit <rakshit087@gmail.com>
 * SPDX-FileContributor: William Espindola <oi@williamespindola.com.br>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\InvalidValidatorException;
use Respect\Validation\Test\RuleTestCase;

#[Group('validator')]
#[CoversClass(CreditCard::class)]
final class CreditCardTest extends RuleTestCase
{
    #[Test]
    public function should_throw_exception_when_credit_card_brand_is_not_valid(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessageMatches('/"RespectCard" is not a valid credit card brand \(Available: .+\)/');

        new CreditCard('RespectCard');
    }

    /** @return iterable<array{CreditCard, mixed}> */
    public static function providerForValidInput(): iterable
    {
        $general = new CreditCard();
        $amex = new CreditCard(CreditCard::AMERICAN_EXPRESS);
        $diners = new CreditCard(CreditCard::DINERS_CLUB);
        $discover = new CreditCard(CreditCard::DISCOVER);
        $jcb = new CreditCard(CreditCard::JCB);
        $master = new CreditCard(CreditCard::MASTERCARD);
        $visa = new CreditCard(CreditCard::VISA);
        $rupay = new CreditCard(CreditCard::RUPAY);

        return [
            [$general, 5555444433331111], // MasterCard 5 BIN Range
            [$general, '5376 7473 9720 8720'], // MasterCard 5 BIN Range
            [$master, '5376 7473 9720 8720'],
            [$general, '2223000048400011'], // MasterCard 2 BIN Range
            [$master, '2222 4000 4124 0011'],
            [$master, '2221000000000009'], // MasterCard 2 BIN Range lower bound
            [$master, '2720000000000005'], // MasterCard 2 BIN Range upper bound
            [$general, '4024.0071.5336.1885'], // Visa 16
            [$visa, '4024.0071.5336.1885'],
            [$general, '4024 007 193 879'], // Visa 13
            [$visa, '4024 007 193 879'],
            [$general, '340-3161-9380-9364'], // American Express
            [$amex, '340-3161-9380-9364'],
            [$general, '30351042633884'], // Diners Club
            [$diners, '30351042633884'],
            [$general, '6011000990139424'], // Discover
            [$discover, '6011000990139424'],
            [$general, '3566002020360505'], // JBC
            [$jcb, '3566002020360505'],
            [$jcb, '3528000000000007'], // JCB 35 BIN Range lower bound
            [$jcb, '3589000000000003'], // JCB 35 BIN Range upper bound
            [$jcb, '213177777777771'], // JCB 15-digit format
            [$jcb, '180077777777772'], // JCB 15-digit format
            [$general, '6522447005971501'], // RuPay
            [$rupay, '6062973831636410'],
        ];
    }

    /** @return iterable<array{CreditCard, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        $general = new CreditCard();
        $amex = new CreditCard(CreditCard::AMERICAN_EXPRESS);
        $diners = new CreditCard(CreditCard::DINERS_CLUB);
        $discover = new CreditCard(CreditCard::DISCOVER);
        $jcb = new CreditCard(CreditCard::JCB);
        $master = new CreditCard(CreditCard::MASTERCARD);
        $visa = new CreditCard(CreditCard::VISA);

        return [
            [$general, ''],
            [$general, null],
            [$general, []],
            [$general, 'it isnt my credit card number'],
            [$general, '&stR@ng3|) (|-|@r$'],
            [$general, '1234 1234 1234 1234'],
            [$general, '1234.1234.1234.1234'],
            [$master, '6011111111111117'], // Discover
            [$visa, '3530111333300000'], // JCB
            [$amex, '5555555555554444'], // MasterCard
            [$diners, '4012888888881881'], // Visa
            [$discover, '371449635398431'], // American Express
            [$jcb, '38520000023237'], // Diners Club
            [$master, '2200000000000004'], // Luhn-valid, below the MasterCard 2 BIN Range (2221)
            [$master, '2220000000000000'], // Luhn-valid, immediately below the MasterCard 2 BIN Range (2221)
            [$master, '2721000000000004'], // Luhn-valid, above the MasterCard 2 BIN Range (2720)
            [$jcb, '3500000000000009'], // Luhn-valid, below the JCB 35 BIN Range (3528)
            [$jcb, '3590000000000000'], // Luhn-valid, above the JCB 35 BIN Range (3589)
            [$jcb, '2131777777777773'], // Luhn-valid, 16 digits: the 2131 format is 15 digits only
            [$jcb, '1800777777777775'], // Luhn-valid, 16 digits: the 1800 format is 15 digits only
            [$master, '05105105105105100'], // Over-long (17-digit) Luhn-valid number; regression for missing ^ anchor
            [$general, "5376 7473 9720 8720\n"], // Trailing newline; regression for the $ anchor
        ];
    }
}
