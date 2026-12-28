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
use Respect\Validation\Test\Stubs\CountableStub;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(LessThanOrEqual::class)]
final class LessThanOrEqualTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $compareTo, mixed $input): void
    {
        self::assertValidInput(new LessThanOrEqual($compareTo), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $compareTo, mixed $input): void
    {
        self::assertInvalidInput(new LessThanOrEqual($compareTo), $input);
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [10, 9],
            [10, 10],
            ['2010-01-01', '2000-01-01'],
            [new DateTime('today'), new DateTimeImmutable('yesterday')],
            ['18 years ago', '1988-09-09'],
            ['z', 'a'],
            [new CountableStub(3), 2],
        ];
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [10, 11],
            [new DateTimeImmutable('today'), new DateTime('tomorrow')],
            ['now', '+1 minute'],
            ['B', 'C'],
            [new CountableStub(3), 4],
            [1900, '2018-01-25'],
            [10.5, '2018-01-25'],
        ];
    }
}
