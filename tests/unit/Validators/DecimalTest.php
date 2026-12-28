<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: toxxxa <toxxxa@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use stdClass;

use function acos;
use function sqrt;

use const NAN;

#[Group('validator')]
#[CoversClass(Decimal::class)]
final class DecimalTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(int $decimals, mixed $input): void
    {
        self::assertValidInput(new Decimal($decimals), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(int $decimals, mixed $input): void
    {
        self::assertInvalidInput(new Decimal($decimals), $input);
    }

    /** @return iterable<array{int, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [0, 1],
            [1, 1.0],
            [2, 1.00],
            [3, 1.000],
            [2, 1.000],
            [1, 1.000],
            [2, '27990.50'],
            [1, 1.1],
            [1, '1.3'],
            [1, 1.50],
            [1, 10.0],
            [2, 10.00],
            [1, 10.50],
            [2, 10.50],
            [3, '1.000'],
            [3, 123456789.001],
        ];
    }

    /** @return iterable<array{int, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [1, '1.50'],
            [1, '27990.50'],
            [0, 2.0],
            [0, acos(1.01)],
            [0, sqrt(-1)],
            [0, NAN],
            [0, -NAN],
            [0, false],
            [0, true],
            [0, []],
            [0, new stdClass()],
        ];
    }
}
