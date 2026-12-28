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
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\InvalidValidatorException;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(CreditCard::class)]
final class CreditCardTest extends TestCase
{
    #[Test]
    public function should_throw_exception_when_credit_card_brand_is_not_valid(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessageMatches('/"RespectCard" is not a valid credit card brand \(Available: .+\)/');

        new CreditCard('RespectCard');
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new CreditCard(), $input);
    }

    #[Test]
    #[DataProvider('providerForValidInputWithBrand')]
    public function should_validate_valid_input_with_brand(string $brand, mixed $input): void
    {
        self::assertValidInput(new CreditCard($brand), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new CreditCard(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInputWithBrand')]
    public function should_validate_invalid_input_with_brand(string $brand, mixed $input): void
    {
        self::assertInvalidInput(new CreditCard($brand), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [5555444433331111], // MasterCard 5 BIN Range
            ['5376 7473 9720 8720'], // MasterCard 5 BIN Range
            ['2223000048400011'], // MasterCard 2 BIN Range
            ['4024.0071.5336.1885'], // Visa 16
            ['4024 007 193 879'], // Visa 13
            ['340-3161-9380-9364'], // American Express
            ['30351042633884'], // Diners Club
            ['6011000990139424'], // Discover
            ['3566002020360505'], // JBC
            ['6522447005971501'], // RuPay
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInputWithBrand(): iterable
    {
        return [
            [CreditCard::MASTERCARD, '5376 7473 9720 8720'],
            [CreditCard::MASTERCARD, '2222 4000 4124 0011'],
            [CreditCard::MASTERCARD, '2221000000000009'], // MasterCard 2 BIN Range lower bound
            [CreditCard::MASTERCARD, '2720000000000005'], // MasterCard 2 BIN Range upper bound
            [CreditCard::VISA, '4024.0071.5336.1885'],
            [CreditCard::VISA, '4024 007 193 879'],
            [CreditCard::AMERICAN_EXPRESS, '340-3161-9380-9364'],
            [CreditCard::DINERS_CLUB, '30351042633884'],
            [CreditCard::DISCOVER, '6011000990139424'],
            [CreditCard::JCB, '3566002020360505'],
            [CreditCard::JCB, '3528000000000007'], // JCB 35 BIN Range lower bound
            [CreditCard::JCB, '3589000000000003'], // JCB 35 BIN Range upper bound
            [CreditCard::JCB, '213177777777771'], // JCB 15-digit format
            [CreditCard::JCB, '180077777777772'], // JCB 15-digit format
            [CreditCard::RUPAY, '6062973831636410'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [''],
            [null],
            [[]],
            ['it isnt my credit card number'],
            ['&stR@ng3|) (|-|@r$'],
            ['1234 1234 1234 1234'],
            ['1234.1234.1234.1234'],
            ["5376 7473 9720 8720\n"], // Trailing newline; regression for the $ anchor
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForInvalidInputWithBrand(): iterable
    {
        return [
            [CreditCard::MASTERCARD, '6011111111111117'], // Discover
            [CreditCard::VISA, '3530111333300000'], // JCB
            [CreditCard::AMERICAN_EXPRESS, '5555555555554444'], // MasterCard
            [CreditCard::DINERS_CLUB, '4012888888881881'], // Visa
            [CreditCard::DISCOVER, '371449635398431'], // American Express
            [CreditCard::JCB, '38520000023237'], // Diners Club
            [CreditCard::MASTERCARD, '2200000000000004'], // Luhn-valid, below the MasterCard 2 BIN Range (2221)
            [CreditCard::MASTERCARD, '2220000000000000'], // Luhn-valid, immediately below the MasterCard 2 BIN Range (2221)
            [CreditCard::MASTERCARD, '2721000000000004'], // Luhn-valid, above the MasterCard 2 BIN Range (2720)
            [CreditCard::JCB, '3500000000000009'], // Luhn-valid, below the JCB 35 BIN Range (3528)
            [CreditCard::JCB, '3590000000000000'], // Luhn-valid, above the JCB 35 BIN Range (3589)
            [CreditCard::JCB, '2131777777777773'], // Luhn-valid, 16 digits: the 2131 format is 15 digits only
            [CreditCard::JCB, '1800777777777775'], // Luhn-valid, 16 digits: the 1800 format is 15 digits only
            [CreditCard::MASTERCARD, '05105105105105100'], // Over-long (17-digit) Luhn-valid number; regression for missing ^ anchor
        ];
    }
}
