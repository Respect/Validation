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

#[Group('validator')]
#[CoversClass(Graph::class)]
final class GraphTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $additionalChars, mixed $input): void
    {
        self::assertValidInput(new Graph($additionalChars), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $additionalChars, mixed $input): void
    {
        self::assertInvalidInput(new Graph($additionalChars), $input);
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'String with special characters "LKA#@%.54"' => ['', 'LKA#@%.54'],
            'String "foobar"' => ['', 'foobar'],
            'String 16-50' => ['', '16-50'],
            'String 123' => ['', '123'],
            'String with special characters "#$%&*_"' => ['', '#$%&*_'],
            'Ignoring control characters "\n"' => ["\n", "#$%&*_\n~"],
            'Ignoring control characters "\n#\t&\r"' => ["\n#\t&\r", "#$%&*_\n~\t**\r"],
            'Ignoring character "_"' => ['_', 'abc\#$%&*_'],
            'Ignoring characters "# $"' => ['# $', '#$%&*_'],
            'Ignoring character with space' => [' ', '!@#$%^&*(){} abc 123'],
            'Ignoring control characters " \t\n"' => [" \t\n", "[]?+=/\\-_|\"',<>. \t \n abc 123"],
        ];
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'String empty' => ['', ''],
            'Parameter null' => ['', null],
            'String with "\n"' => ['', "foo\nbar"],
            'String with "\t"' => ['', "foo\tbar"],
            'String with "foo bar"' => ['', 'foo bar'],
            'String with space' => ['', ' '],
            'Igonring space' => [' ', "@__§¬¬¬\n"],
            'Ignoring control characters "foo\nbar"' => ["foo\nbar", "foo\nbar\ree"],
        ];
    }
}
