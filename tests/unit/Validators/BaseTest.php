<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Carlos André Ferrari <caferrari@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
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
#[CoversClass(Base::class)]
final class BaseTest extends TestCase
{
    #[Test]
    public function should_throws_exception_when_base_is_not_valid(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage('a base between 1 and 62 is required');

        new Base(63);
    }

    #[Test]
    public function should_throws_exception_when_base_is_smaller_than_one(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage('a base between 1 and 62 is required');

        new Base(0);
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(int $base, mixed $input): void
    {
        self::assertValidInput(new Base($base), $input);
    }

    #[Test]
    #[DataProvider('providerForValidInputWithCustomChars')]
    public function should_validate_valid_input_with_custom_chars(int $base, string $chars, mixed $input): void
    {
        self::assertValidInput(new Base($base, $chars), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(int $base, mixed $input): void
    {
        self::assertInvalidInput(new Base($base), $input);
    }

    /** @return iterable<array{int, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [2, '011010001'],
            [3, '0120122001'],
            [8, '01234567520'],
            [16, '012a34f5675c20d'],
            [20, '012ah34f5675hic20dj'],
            [50, '012ah34f56A75FGhic20dj'],
            [62, 'Z01xSsg5675hic20dj'],
        ];
    }

    /** @return iterable<array{int, string, mixed}> */
    public static function providerForValidInputWithCustomChars(): iterable
    {
        return [
            [2, 'xy', 'xyyxyxxy'],
            [3, 'pfg', 'gfpffp'],
        ];
    }

    /** @return iterable<array{int, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [2, ''],
            [3, ''],
            [8, ''],
            [16, ''],
            [20, ''],
            [50, ''],
            [62, ''],
            [2, '01210103001'],
            [3, '0120125f2001'],
            [8, '01234dfZ567520'],
            [16, '012aXS34f5675c20d'],
            [20, '012ahZX34f5675hic20dj'],
            [50, '012ahGZ34f56A75FGhic20dj'],
            [61, 'Z01xSsg5675hic20dj'],
            [2, "011010001\n"],
        ];
    }
}
