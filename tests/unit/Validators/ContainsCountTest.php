<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use stdClass;

#[Group('validator')]
#[CoversClass(ContainsCount::class)]
final class ContainsCountTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $containsValue, int $count, mixed $input): void
    {
        self::assertValidInput(new ContainsCount($containsValue, $count), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $containsValue, int $count, mixed $input): void
    {
        self::assertInvalidInput(new ContainsCount($containsValue, $count), $input);
    }

    /** @return iterable<array{mixed, int, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['foo', 2, ['foo', 'bar', 'foo']],
            ['foo', 1, 'foo bar'],
            ['foo', 2, 'foo bar foo'],
            ['a', 3, 'banana'],
            ['1', 1, ['1', 2, 3]],
            [1, 1, [1, 2, 3]],
            ['A', 0, 'banana'],
            ['a', 3, 'banana'],
            ['foo', 0, 'bar'],
        ];
    }

    /** @return iterable<array{mixed, int, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['foo', 2, ['foo', 'bar']],
            ['foo', 2, 'foo bar'],
            ['a', 2, 'banana'],
            ['1', 1, [1, 2, 3]],
            ['A', 2, 'banana'],
            ['A', 3, 'banana'],
            ['foo', 2, 'FOO bar foo'],
            ['foo', 1, null],
            ['foo', 1, new stdClass()],
            ['', 1, ''],
        ];
    }
}
