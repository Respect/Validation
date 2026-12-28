<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Mazen Touati <mazen_touati@hotmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use stdClass;

use function extension_loaded;

#[Group('validator')]
#[CoversClass(Iban::class)]
final class IbanTest extends TestCase
{
    protected function setUp(): void
    {
        if (extension_loaded('bcmath')) {
            return;
        }

        $this->markTestSkipped('You need bcmath to execute this test');
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Iban(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Iban(), $input);
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'Belgium' => ['BE71 0961 2345 6769'],
            'Benin' => ['BJ66 BJ18 5011 0000 1400 0247 0305'],
            'Burkina Faso' => ['BF42 BF08 4010 1900 7253 6000 0337'],
            'Cameroon' => ['CM21 9100 1000 9020 0000 0990 107'],
            'Chad' => ['TD89 6000 3000 2037 1047 6460 236'],
            'Comoros' => ['KM46 0009 9000 0100 0007 2000 288'],
            'Congo' => ['CG39 3000 8031 1061 0019 3601 118'],
            'Costa Rica' => ['CR05 0152 0200 1026 2840 66'],
            'Equatorial Guinea' => ['GQ70 9500 1000 6000 0000 0996 079'],
            'France' => ['FR76 3000 6000 0112 3456 7890 189'],
            'Gabon' => ['GA21 4000 1090 7007 9710 0014 674'],
            'Germany' => ['DE89 3704 0044 0532 0130 00'],
            'Greece' => ['GR96 0810 0010 0000 0123 4567 890'],
            'Ivory Coast' => ['CI93 CI05 9010 1012 1679 6710 0188'],
            'Mali' => ['ML13 ML01 6012 0602 0401 4198 2888'],
            'Niger' => ['NE58 NE09 5010 0316 0567 2500 0142'],
            'Romania' => ['RO09 BCYP 0000 0012 3456 7890'],
            'Saudi Arabia' => ['SA44 2000 0001 2345 6789 1234'],
            'Senegal' => ['SN08 SN00 0010 0100 0000 2006 0145'],
            'Spain' => ['ES79 2100 0813 6101 2345 6789'],
            'Sweden' => ['SE35 5000 0000 0549 1000 0003'],
            'Switzerland' => ['CH56 0483 5012 3456 7800 9'],
            'Switzerland without spaces' => ['CH9300762011623852957'],
            'Togo' => ['TG53 TG05 5017 0814 0941 5000 0453'],
            'United Kingdom' => ['GB98 MIDL 0700 9312 3456 78'],
        ];
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'Array' => [[]],
            'Number' => [123456789],
            'Bool' => [true],
            'Object' => [new stdClass()],
            'Empty' => [''],
            'Alpha' => ['ABCDEFGHIKLMNOPQRSTVXYZ'],
            'Symbols' => ['&"\'(-_)@-*/+.'],
            'SwedenWrong' => ['SE35 5000 5880 7742'],
            'SwitzerlandWrong' => ['CH93 5000 5880 7742'],
            'HungaryWrong' => ['HU42 5000 5880 7742'],
            'GermanydWrong' => ['DE89 5000 5880 7742'],
            'BeninWrongChecksum' => ['BJ67 BJ18 5011 0000 1400 0247 0305'],
            'BeninTooShort' => ['BJ94 BJ18 5011 0000 1400 0247 030'],
            'BeninTooLong' => ['BJ18 BJ18 5011 0000 1400 0247 0305 0'],
            'CameroonTooLong' => ['CM21 9100 1000 9020 0000 0990 1070'],
            'CostaRicaOldFormat' => ['CR05 1520 2001 0262 8406 6'],
            'lowercase letter passing the character check' => ['BE7109612345676a'],
            'punctuation passing the character check' => ['BE7109612345676!'],
            'valid IBAN with trailing newline' => ["GB98 MIDL 0700 9312 3456 78\n"],
        ];
    }
}
