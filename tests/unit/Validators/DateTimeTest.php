<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Emmerson Siqueira <emmersonsiqueira@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use DateTime as DateTimeMutable;
use DateTimeImmutable;
use DateTimeInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

use function date_default_timezone_get;
use function date_default_timezone_set;

#[Group('validator')]
#[CoversClass(DateTime::class)]
final class DateTimeTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForDateTimeWithTimezone')]
    public function should_validate_no_matter_timezone(string $format, string $input, string $timezone): void
    {
        $currentTimezone = date_default_timezone_get();

        date_default_timezone_set($timezone);

        $validator = new DateTime($format);

        self::assertValidInput($validator, $input);

        date_default_timezone_set($currentTimezone);
    }

    /** @return mixed[][] */
    public static function providerForDateTimeWithTimezone(): array
    {
        return [
            ['c', '2004-02-12T15:19:21+00:00', 'Europe/Amsterdam'],
            ['c', '2004-02-12T15:19:21+00:00', 'UTC'],
            ['d/m/Y', '23/05/1987', 'Europe/Amsterdam'],
            ['d/m/Y', '23/05/1987', 'UTC'],
            ['r', 'Thu, 29 Dec 2005 01:02:03 +0000', 'Europe/Amsterdam'],
            ['r', 'Thu, 29 Dec 2005 01:02:03 +0000', 'UTC'],
            ['Ym', '202305', 'Europe/Amsterdam'],
            ['Ym', '202305', 'UTC'],
        ];
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new DateTime(), $input);
    }

    #[Test]
    #[DataProvider('providerForValidInputWithFormat')]
    public function should_validate_valid_input_with_format(string $format, mixed $input): void
    {
        self::assertValidInput(new DateTime($format), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new DateTime(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInputWithFormat')]
    public function should_validate_invalid_input_with_format(string $format, mixed $input): void
    {
        self::assertInvalidInput(new DateTime($format), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['now'],
            ['today'],
            ['tomorrow'],
            ['yesterday'],
            ['+1 day'],
            ['next Thursday'],
            ['+1 week 2 days 4 hours 2 seconds'],
            [2018],
            [new DateTimeMutable()],
            [new DateTimeImmutable()],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInputWithFormat(): iterable
    {
        return [
            ['Y-m-d', '2009-09-09'],
            ['d/m/Y', '23/05/1987'],
            ['c', '2004-02-12T15:19:21+00:00'],
            ['r', 'Thu, 29 Dec 2005 01:02:03 +0000'],
            ['U', 1464658596],
            ['h', 6],
            ['Ym', 202305],
            [DateTimeInterface::RFC3339, '2018-02-23T12:00:00+00:00'],
            [DateTimeInterface::RFC3339_EXTENDED, '2024-02-04T14:14:47.000+00:00'],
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
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForInvalidInputWithFormat(): iterable
    {
        return [
            ['Y-m-d', '2009-12-00'],
            ['Y-m-d', '2018-02-29'],
            ['h', 24],
            ['c', new DateTimeMutable()],
            ['c', new DateTimeImmutable()],
            ['Y-m-d H:i:s', '21-3-123:12:01'],
            [DateTimeInterface::RFC3339_EXTENDED, '2005-12-30T01:02:03Z'],
            [DateTimeInterface::RFC3339_EXTENDED, '1937-01-01T12:00:27.87+00:20'],
        ];
    }
}
