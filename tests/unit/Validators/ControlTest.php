<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Andre Ramaciotti <andre@ramaciotti.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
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
#[CoversClass(Control::class)]
final class ControlTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $additionalChars, mixed $input): void
    {
        self::assertValidInput(new Control($additionalChars), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $additionalChars, mixed $input): void
    {
        self::assertInvalidInput(new Control($additionalChars), $input);
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            '\n' => ['', "\n"],
            '\r' => ['', "\r"],
            '\t' => ['', "\t"],
            '\n\r\t' => ['', "\n\r\t"],
            'Ignoring all characters' => ['!@#$%^&*(){} ', '!@#$%^&*(){} '],
            'Ignoring some characters' => ['[]?+=/\\-_|"\',<>. ', "[]?+=/\\-_|\"',<>. \t \n"],
        ];
    }

    /** @return iterable<array-key, array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'empty parameter' => ['', ''],
            '16-50' => ['', '16-50'],
            'a' => ['', 'a'],
            'white space' => ['', ' '],
            'Foo' => ['', 'Foo'],
            '12.1' => ['', '12.1'],
            '"-12"' => ['', '-12'],
            '-12' => ['', -12],
            'alganet' => ['', 'alganet'],
            'empty array parameter' => ['', []],
            'object' => ['', new stdClass()],
        ];
    }
}
