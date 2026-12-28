<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use DateTime;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\InvalidValidatorException;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(Date::class)]
final class DateTest extends TestCase
{
    #[Test]
    #[DataProvider('validFormatsProvider')]
    public function should_throw_an_exception_when_format_is_not_valid(string $format): void
    {
        $this->expectException(InvalidValidatorException::class);

        new Date($format);
    }

    /** @return string[][] */
    public static function validFormatsProvider(): array
    {
        return [
            ['Y-m-d H:i:s'],
            ['c'],
            ["Y-m-d\n"],
        ];
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Date(), $input);
    }

    #[Test]
    #[DataProvider('providerForValidInputWithFormat')]
    public function should_validate_valid_input_with_format(string $format, mixed $input): void
    {
        self::assertValidInput(new Date($format), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Date(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInputWithFormat')]
    public function should_validate_invalid_input_with_format(string $format, mixed $input): void
    {
        self::assertInvalidInput(new Date($format), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['2017-12-31'],
            ['2020-02-29'],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInputWithFormat(): iterable
    {
        return [
            ['m/d/y', '12/31/17'],
            ['F jS, Y', 'May 1st, 2017'],
            ['Ydm', 20173112],
            ['d/m', '15/03'],
            ['m/d', '03/15'],
            ['d', '15'],
            ['F j', 'March 5'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['not-a-date'],
            [[]],
            [true],
            [false],
            [null],
            [''],
            ['1988-02-30'],
            ['2019-02-29'],
            [new DateTime()],
            [new DateTimeImmutable()],
            [''],
            ['2014-99'],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForInvalidInputWithFormat(): iterable
    {
        return [
            ['d/m/y', '12/31/17'],
            ['Y-m-d', '2009-12-00'],
            ['Y-m-d', '2018-02-29'],
            ['d', 1],
            ['Y-m', '2014-99'],
            ['m', '99'],
            ['d/m', '31/02'],
        ];
    }
}
