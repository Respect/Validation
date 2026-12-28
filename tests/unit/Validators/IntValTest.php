<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Benevides <danilobenevides01@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: bmorg <contact@bmorg.io>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use stdClass;

use const PHP_INT_MAX;

#[Group('validator')]
#[CoversClass(IntVal::class)]
final class IntValTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new IntVal(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new IntVal(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [16],
            ['165'],
            [123456],
            [PHP_INT_MAX],
            ['06'],
            ['09'],
            ['0'],
            ['00'],
            [0b101010],
            [0x2a],
            ['089'],
            [-42],
            ['-42'],
            ['-042'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [''],
            [new stdClass()],
            [[]],
            [null],
            ['a'],
            ['1.0'],
            [1.0],
            [' '],
            [true],
            [false],
            ['Foo'],
            ['1.44'],
            [1e-5],
            ['089ab'],
            ["42\n"],
        ];
    }
}
