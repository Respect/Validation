<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Singwai Chan <singwai.chan@live.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(Subset::class)]
final class SubsetTest extends TestCase
{
    /** @param array<mixed> $superset */
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(array $superset, mixed $input): void
    {
        self::assertValidInput(new Subset($superset), $input);
    }

    /** @param array<mixed> $superset */
    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(array $superset, mixed $input): void
    {
        self::assertInvalidInput(new Subset($superset), $input);
    }

    /** @return iterable<array{array<mixed>, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [[], []],
            [[1], [1]],
            [[1, 1], [1]],
            [[1], [1, 1]],
            [[2, 1, 3], [1, 2]],
            [[1, 2, 3], [1, 2]],
            [['a', 1, 2], [1]],
        ];
    }

    /** @return iterable<array{array<mixed>, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [[], '1'],
            [[], [1]],
            [[1], [2]],
            [[1, 2], [1, 2, 3]],
            [['a', 'b'], ['c']],
        ];
    }
}
