<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Benevides <danilobenevides01@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(In::class)]
final class InTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $haystack, mixed $input): void
    {
        self::assertValidInput(new In($haystack), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $haystack, mixed $input): void
    {
        self::assertInvalidInput(new In($haystack), $input);
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['', ''],
            [[null], null],
            [['0'], '0'],
            [[0], 0],
            [['foo', 'bar'], 'foo'],
            ['barfoobaz', 'foo'],
            ['foobarbaz', 'foo'],
            ['barbazfoo', 'foo'],
            [['1', 2, 3], '1'],
        ];
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['0', 'abc'],
            ['0', null],
            [0, null],
            ['', null],
            [[], null],
            ['barfoobaz', ''],
            ['barfoobaz', null],
            ['barfoobaz', 0],
            ['barfoobaz', '0'],
            [['foo', 'bar'], 'bat'],
            ['barfaabaz', 'foo'],
            ['faabarbaz', 'foo'],
            ['baabazfaa', 'foo'],
            [[1, 2, 3], '1'],
        ];
    }
}
