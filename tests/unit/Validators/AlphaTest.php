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
#[CoversClass(Alpha::class)]
final class AlphaTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $additionalChars, mixed $input): void
    {
        self::assertValidInput(new Alpha($additionalChars), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $additionalChars, mixed $input): void
    {
        self::assertInvalidInput(new Alpha($additionalChars), $input);
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'alphabetic' => ['', 'alganet'],
            'alphabetic with one exception' => ['.', 'google.com'],
            'alphabetic with multiple exceptions' => ['0-9', '0alg-anet9'],
            'non-alphabetic with only exceptions' => ['!@#$%^&*(){}', '!@#$%^&*(){}'],
            'multiple characters to ignore' => ['- ', 'a-b c'],
        ];
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'empty string' => ['', ''],
            'symbols' => ['', '@#$'],
            'underscore' => ['', '_'],
            'non ASCII chars' => ['', 'dgç'],
            'alphanumeric' => ['', '122al'],
            'digits as string' => ['', '122'],
            'integers' => ['', 11123],
            'zero' => ['', 0],
            'null' => ['', null],
            'object' => ['', new stdClass()],
            'array' => ['', []],
            'newline' => ['', "\nabc"],
            'tab' => ['', "\tdef"],
            'alphabetic with spaces' => ['', 'alganet alganet'],
        ];
    }
}
