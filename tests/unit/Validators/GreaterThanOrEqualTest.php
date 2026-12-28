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
#[CoversClass(GreaterThanOrEqual::class)]
final class GreaterThanOrEqualTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $compareTo, mixed $input): void
    {
        self::assertValidInput(new GreaterThanOrEqual($compareTo), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $compareTo, mixed $input): void
    {
        self::assertInvalidInput(new GreaterThanOrEqual($compareTo), $input);
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            // From documentation
            [10, 10],
            [10, 11],
            ['2010-01-01', '2010-01-01'],
            [new DateTime('yesterday'), new DateTimeImmutable('tomorrow')],
            ['1988-09-09', '18 years ago'],
            ['a', 'b'],

            [100, 165.0],
            [-100, 200],
            [200, 200],
            [200, 300],
            ['a', 'a'],
            ['a', 'c'],
            ['yesterday', 'now'],
            // Samples from issue #178
            ['13-05-2014 03:16', '20-05-2014 03:16'],
            [new DateTime('13-05-2014 03:16'), new DateTime('20-05-2014 03:16')],
            ['13-05-2014 03:16', new DateTime('20-05-2014 03:16')],
            [new DateTime('13-05-2014 03:16'), '20-05-2014 03:16'],
            [50, 50],
            [new CountableStub(10), 10],
        ];
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            // From documentation
            [10, 9],
            ['2011-01-01', '2009-01-01'],
            [new DateTimeImmutable('+1 month'), new DateTime('today')],
            ['+1 minute', new DateTime('now')],
            ['C', 'A'],

            [100, ''],
            [100, ''],
            [500, 300],
            [0, -250],
            [0, -50],
            [new CountableStub(1), 0],
            [2040, '2018-01-25'],
            [10.5, '2018-01-25'],
        ];
    }
}
