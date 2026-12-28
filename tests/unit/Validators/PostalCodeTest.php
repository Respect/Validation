<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Bogus <g.predl@edis.at>
 * SPDX-FileContributor: Daniel Altenburg
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Markus.Lauer <markus@kfm-motorraeder.de>
 * SPDX-FileContributor: Mateusz Burzyński <matburzy@gmail.com>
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
#[CoversClass(PostalCode::class)]
final class PostalCodeTest extends TestCase
{
    #[Test]
    public function should_validate_empty_strings_when_using_default_pattern(): void
    {
        $validator = new PostalCode('ZW');

        self::assertValidInput($validator, '');
    }

    #[Test]
    public function should_not_validate_non_empty_strings_when_using_default_pattern(): void
    {
        $validator = new PostalCode('ZW');

        self::assertInvalidInput($validator, ' ');
    }

    #[Test]
    public function should_throws_exception_when_country_code_is_not_valid(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage('Cannot validate postal code from "Whatever" country');

        new PostalCode('Whatever');
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $countryCode, mixed $input): void
    {
        self::assertValidInput(new PostalCode($countryCode), $input);
    }

    #[Test]
    #[DataProvider('providerForValidInputWithFormatted')]
    public function should_validate_valid_input_with_formatted(string $countryCode, bool $formatted, mixed $input): void
    {
        self::assertValidInput(new PostalCode($countryCode, $formatted), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $countryCode, mixed $input): void
    {
        self::assertInvalidInput(new PostalCode($countryCode), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInputWithFormatted')]
    public function should_validate_invalid_input_with_formatted(string $countryCode, bool $formatted, mixed $input): void
    {
        self::assertInvalidInput(new PostalCode($countryCode, $formatted), $input);
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['BR', '02179-000'],
            ['BR', '02179000'],
            ['CA', 'A1A 2B2'],
            ['GB', 'GIR 0AA'],
            ['GB', 'PR1 9LY'],
            ['US', '02179'],
            ['YE', ''],
            ['PL', '99-300'],
            ['NL', '1012 GX'],
            ['NL', '1012GX'],
            ['PT', '3660-606'],
            ['PT', '3660606'],
            ['CO', '110231'],
            ['KR', '03187'],
            ['IE', 'D14 YD91'],
            ['IE', 'D6W 3333'],
            ['EC', '170515'],
            ['IL', '7019900'],
            ['IL', '94142'],
            ['KY', 'KY1-1102'],
            ['KY', 'KY2-2001'],
            ['KY', 'KY2-2001'],
            ['KY', 'KY3-2500'],
            ['AM', '0010'],
            ['RS', '24430'],
            ['RS', '244300'],
            ['GR', '24430'],
            ['GR', '244 30'],
            ['KH', '12080'],
            ['KH', '120802'],
            ['FK', 'FIQQ 1ZZ'],
            ['IE', 'D02 X285'],
        ];
    }

    /** @return iterable<array{string, bool, mixed}> */
    public static function providerForValidInputWithFormatted(): iterable
    {
        return [
            ['CZ', true, '120 80'],
            ['BH', true, '123'],
            ['BH', true, '1234'],
            ['LB', true, '1234 5678'],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['BR', '02179'],
            ['BR', '02179.000'],
            ['CA', '1A1B2B'],
            ['GB', 'GIR 00A'],
            ['US', '021 79'],
            ['YE', '02179'],
            ['PL', '99300'],
            ['KR', '548940'],
            ['KR', '548-940'],
            ['EC', 'A1234B'],
            ['KY', 'KY4-2500'],
            ['AM', '375010'],
            ['KH', '1208'],
            ['GB', 'hello SW1A 2AA'],
            ['GB', 'GIR 0AA, London'],
            ['FK', 'xxFIQQ 1ZZyy'],
            ['IE', 'D02 X285 junk'],
            ['US', "02179\n"],
            ['GB', "PR1 9LY\n"],
            ['ZW', "\n"],
            ['PT', "3660-606\n"],
            ['PT', "3660606\n"],
            ['CZ', "120\n80"],
            ['MT', "ABC\n1234"],
            ['GB', "GIR\n0AA"],
        ];
    }

    /** @return iterable<array{string, bool, mixed}> */
    public static function providerForInvalidInputWithFormatted(): iterable
    {
        return [
            ['GB', true, 'GIR0AA'],
            ['GB', true, 'PR19LY'],
            ['CZ', true, '12080'],
            ['GB', true, 'hello AB1 1AA'],
            ['BH', true, '1234abc'],
            ['BH', true, 'xx123'],
            ['LB', true, 'junk1234'],
        ];
    }
}
