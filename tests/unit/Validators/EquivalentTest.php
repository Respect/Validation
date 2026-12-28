<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use ArrayObject;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(Equivalent::class)]
final class EquivalentTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $compareTo, mixed $input): void
    {
        self::assertValidInput(new Equivalent($compareTo), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $compareTo, mixed $input): void
    {
        self::assertInvalidInput(new Equivalent($compareTo), $input);
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [1, true],
            ['Something', 'something'],
            [[1, 2, 3], [1, 2, 3]],
            [(object) ['foo' => 'bar'], (object) ['foo' => 'bar']],
            [new ArrayObject([1, 2, 3, 4, 5]), new ArrayObject([1, 2, 3, 4, 5])],
        ];
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [1, false],
            ['Something', 'something else'],
            [[1, 2, 3], [1, 2, 3, 4]],
            [(object) ['foo' => 'bar'], (object) ['foo' => 42]],
        ];
    }
}
