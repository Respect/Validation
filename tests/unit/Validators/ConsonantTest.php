<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Kleber Hamada Sato <kleberhs007@yahoo.com>
 * SPDX-FileContributor: Nick Lombard <github@jigsoft.co.za>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use stdClass;

#[Group('validator')]
#[CoversClass(Consonant::class)]
final class ConsonantTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $additionalChars, mixed $input): void
    {
        self::assertValidInput(new Consonant($additionalChars), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $additionalChars, mixed $input): void
    {
        self::assertInvalidInput(new Consonant($additionalChars), $input);
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'Letter "b"' => ['', 'b'],
            'Letter "c"' => ['', 'c'],
            'Letter "d"' => ['', 'd'],
            'Letter "w"' => ['', 'w'],
            'Letter "y"' => ['', 'y'],
            'String "bcdfghklmnp"' => ['', 'bcdfghklmnp'],
            'String with space in the middle "bcdfghklm np"' => ['', 'bcdfghklm np'],
            'String "qrst"' => ['', 'qrst'],
            'String with cntrl "\nz\t"' => ['', "\nz\t"],
            'String "zbcxwyrspq"' => ['', 'zbcxwyrspq'],
            'Ignoring characters "!@#$%^&*(){}"' => ['!@#$%^&*(){}', '!@#$%^&*(){} bc dfg'],
            'Ignoring characters "[]?+=/\\-_|"\',<>."' => [
                '[]?+=/\\-_|"\',<>.',
                "[]?+=/\\-_|\"',<>. \t \n bc dfg",
            ],
        ];
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'Parameter empty' => ['', ''],
            'Letter "a"' => ['', 'a'],
            'Parameter "null"' => ['', null],
            'Number "16"' => ['', '16'],
            'Alphabet "aeiou"' => ['', 'aeiou'],
            'String "Foo"' => ['', 'Foo'],
            'Negative integer "-50"' => ['', -50],
            'String "basic"' => ['', 'basic'],
            'Array empty' => ['', []],
            'Integer' => ['', 10],
            'Instance stdClass' => ['', new stdClass()],
        ];
    }
}
