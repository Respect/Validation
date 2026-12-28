<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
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
#[CoversClass(Vowel::class)]
final class VowelTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $additionalChars, mixed $input): void
    {
        self::assertValidInput(new Vowel($additionalChars), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $additionalChars, mixed $input): void
    {
        self::assertInvalidInput(new Vowel($additionalChars), $input);
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['', 'a'],
            ['', 'e'],
            ['', 'i'],
            ['', 'o'],
            ['', 'u'],
            ['', 'aeiou'],
            ['', 'uoiea'],
            ['!@#$%^&*(){}', '!@#$%^&*(){}aeoiu'],
            ['[]?+=/\\-_|"\',<>.', '[]?+=/\\-_|"\',<>.aeoiu'],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['', ''],
            ['', ' '],
            ['', "\n"],
            ['', "\t"],
            ['', "\r"],
            ['', null],
            ['', '16'],
            ['', 'F'],
            ['', 'g'],
            ['', 'Foo'],
            ['', -50],
            ['', 'basic'],
            ['', "a\n"],
        ];
    }
}
