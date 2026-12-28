<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Benevides <danilobenevides01@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Jayson Reis <santosdosreis@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use DateTime;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(LeapDate::class)]
final class LeapDateTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $format, mixed $input): void
    {
        self::assertValidInput(new LeapDate($format), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $format, mixed $input): void
    {
        self::assertInvalidInput(new LeapDate($format), $input);
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['Y-m-d', '1988-02-29'],
            ['Y-m-d', '1992-02-29'],
            ['Y-m-d', new DateTime('1988-02-29')],
            ['Y-m-d', new DateTime('1992-02-29')],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['Y-m-d', '1989-02-29'],
            ['Y-m-d', '1993-02-29'],
            ['Y-m-d', new DateTime('1989-02-29')],
            ['Y-m-d', new DateTime('1993-02-29')],
            ['Y-m-d', []],
            ['Y-m-d', ''],
            ['Y-m-d', '29/02/1988'],
        ];
    }
}
