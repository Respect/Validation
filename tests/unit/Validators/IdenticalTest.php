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
use stdClass;

#[Group('validator')]
#[CoversClass(Identical::class)]
final class IdenticalTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $compareTo, mixed $input): void
    {
        self::assertValidInput(new Identical($compareTo), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $compareTo, mixed $input): void
    {
        self::assertInvalidInput(new Identical($compareTo), $input);
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForValidInput(): iterable
    {
        $object = new stdClass();

        return [
            ['foo', 'foo'],
            [[], []],
            [$object, $object],
            [10, 10],
            [10.0, 10.0],
        ];
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [2, new ArrayObject([1, 2])],
            [42, '42'],
            ['foo', 'bar'],
            [[1], []],
            [new stdClass(), new stdClass()],
            [10, 10.0],
        ];
    }
}
