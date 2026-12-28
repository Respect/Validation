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
#[CoversClass(Time::class)]
final class TimeTest extends TestCase
{
    #[Test]
    #[DataProvider('invalidFormatsProvider')]
    public function should_throw_an_exception_when_format_is_not_valid(string $format): void
    {
        $this->expectException(InvalidValidatorException::class);

        new Time($format);
    }

    /** @return mixed[][] */
    public static function invalidFormatsProvider(): array
    {
        return [
            ['Y-m-d H:i:s'],
            ['M g:i A'],
            ["H:i:s\n"],
        ];
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Time(), $input);
    }

    #[Test]
    #[DataProvider('providerForValidInputWithFormat')]
    public function should_validate_valid_input_with_format(string $format, mixed $input): void
    {
        self::assertValidInput(new Time($format), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Time(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['00:00:00'],
            ['23:20:59'],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInputWithFormat(): iterable
    {
        return [
            ['H:i', '23:59'],
            ['g:i A', '8:13 AM'],
            ['His', 232059],
            ['H:i:s.u', '08:16:01.000000'],
            ['ga', '3am'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['00:00:60'],
            ['00:60:00'],
            ['24:00:00'],
            ['00:00'],
            [new DateTime()],
            [new DateTimeImmutable()],
            [''],
        ];
    }
}
