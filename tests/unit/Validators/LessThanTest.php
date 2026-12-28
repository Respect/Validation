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
#[CoversClass(LessThan::class)]
final class LessThanTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $compareTo, mixed $input): void
    {
        self::assertValidInput(new LessThan($compareTo), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $compareTo, mixed $input): void
    {
        self::assertInvalidInput(new LessThan($compareTo), $input);
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [10, 9],
            ['2010-01-01', '2000-01-01'],
            ['today', '3 days ago'],
            ['b', 'a'],
            [new CountableStub(5), 4],
        ];
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [10, 10],
            ['2010-01-01', '2020-01-01'],
            ['yesterday', 'tomorrow'],
            ['a', 'z'],
            [new CountableStub(5), 6],
            [1900, '2018-01-25'],
            [10.5, '2018-01-25'],
        ];
    }
}
