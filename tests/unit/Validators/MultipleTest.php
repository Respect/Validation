<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Benevides <danilobenevides01@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Jean Pimentel <jeanfap@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(Multiple::class)]
final class MultipleTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(int $multipleOf, mixed $input): void
    {
        self::assertValidInput(new Multiple($multipleOf), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(int $multipleOf, mixed $input): void
    {
        self::assertInvalidInput(new Multiple($multipleOf), $input);
    }

    /** @return iterable<array{int, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [5, 20],
            [5, 5],
            [5, 0],
            [5, -500],
            [1, 0],
            [1, 1],
            [1, 2],
            [1, 3],
            [0, 0], // Only 0 is multiple of 0
        ];
    }

    /** @return iterable<array{int, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [5, 11],
            [5, 3],
            [5, -1],
            [3, 4],
            [10, -8],
            [10, 57],
            [10, 21],
            [0, 1],
            [0, 2],
        ];
    }
}
