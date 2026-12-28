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

#[Group('validator')]
#[CoversClass(Digit::class)]
final class DigitTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $additionalChars, mixed $input): void
    {
        self::assertValidInput(new Digit($additionalChars), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $additionalChars, mixed $input): void
    {
        self::assertInvalidInput(new Digit($additionalChars), $input);
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'positive integer' => ['', 165],
            'positive string-integer' => ['', '01650'],
            'positive string-integer with one exception' => ['-', '16-50'],
            'positive string-integer with multiple exceptions' => ['.-', '16-5.0'],
            'only exceptions' => ['!@#$%^&*(){}', '!@#$%^&*(){}'],
            'multiple exceptions' => ['.-', '012.071.070-69'],
            'float' => ['', 1.0],
            'boolean true' => ['', true],
            'octal' => ['', 01],
            'string-octal' => ['', '01'],
        ];
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'empty' => ['', ''],
            'with spaces' => ['', '16 50'],
            'with tabs' => ['', "1\t1"],
            'with newlines' => ['', "1\n1"],
            'null' => ['', null],
            'with non-numeric' => ['', '16-50'],
            'alphabetic' => ['', 'a'],
            'alphanumeric' => ['', 'a1'],
            'negative integer' => ['', -12],
            'negative string-integer' => ['', '-12'],
            'float-string' => ['', '1.0'],
            'negative float' => ['', -1.1],
            'negative string-float' => ['', '-1.1'],
            'boolean false' => ['', false],
        ];
    }
}
