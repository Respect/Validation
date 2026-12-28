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

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\Stubs\CountableStub;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(GreaterThan::class)]
final class GreaterThanTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $compareTo, mixed $input): void
    {
        self::assertValidInput(new GreaterThan($compareTo), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $compareTo, mixed $input): void
    {
        self::assertInvalidInput(new GreaterThan($compareTo), $input);
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [10, 11],
            ['2010-01-01', '2020-01-01'],
            ['yesterday', 'now'],
            ['A', 'B'],
            [new CountableStub(3), 4],
        ];
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [10, 9],
            ['2010-01-01', '2000-01-01'],
            ['18 years ago', '5 days later'],
            ['c', 'a'],
            [new CountableStub(3), 3],
            [1900, '2018-01-25'],
            [10.5, '2018-01-25'],
        ];
    }
}
