<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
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
#[CoversClass(Alnum::class)]
final class AlnumTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $additionalChars, mixed $input): void
    {
        self::assertValidInput(new Alnum($additionalChars), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $additionalChars, mixed $input): void
    {
        self::assertInvalidInput(new Alnum($additionalChars), $input);
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['', 'alganet'],
            ['- ! :', 'foo :- 123 !'],
            ['0-9', '0alg-anet0'],
            ['', '1'],
            ['', 'a'],
            ['', 'foobar'],
            ['_', 'rubinho_'],
            ['.', 'google.com'],
            [' ', 'alganet alganet'],
            ['', 0],
            ['!@#$%^&*(){}', '!@#$%^&*(){}abc123'],
            ['[]?+=/\\-_|"\',<>.', '[]?+=/\\-_|"\',<>.abc123'],
            ["[]?+=/\\-_|\"',<>. \t\n", "abc[]?+=/\\-_|\"',<>. \t\n123"],
            ['-*', 'a-1*d'],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['', ''],
            ['', 'number 100%'],
            ['%', 'number 100%'],
            ['', '@#$'],
            ['', '_'],
            ['', 'dgç'],
            ['', 1e21],
            ['', null],
            ['', new stdClass()],
            ['', []],
            ['%', 'number 100%'],
            ['', "\t"],
            ['', "\n"],
            ['', "\nabc"],
            ['', "\tdef"],
            ['', "\nabc \t"],
            ['', 'alganet alganet'],
        ];
    }
}
