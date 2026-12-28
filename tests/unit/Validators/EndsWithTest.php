<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: William Espindola <oi@williamespindola.com.br>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(EndsWith::class)]
final class EndsWithTest extends TestCase
{
    /** @param array<mixed> $endValues */
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $endValue, array $endValues, mixed $input): void
    {
        self::assertValidInput(new EndsWith($endValue, ...$endValues), $input);
    }

    /** @param array<mixed> $endValues */
    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $endValue, array $endValues, mixed $input): void
    {
        self::assertInvalidInput(new EndsWith($endValue, ...$endValues), $input);
    }

    /** @return iterable<array{mixed, array<mixed>, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['foo', [], ['bar', 'foo']],
            ['foo', [], 'barbazfoo'],
            ['foo', [], 'foobazfoo'],
            ['foo', ['bar'], 'bazbar'],
            ['foo', ['bar'], ['baz', 'bar']],
            [1, [], [2, 3, 1]],
            ['1', [], [2, 3, '1']],
        ];
    }

    /** @return iterable<array{mixed, array<mixed>, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['foo', [], ''],
            ['bat', [], ['bar', 'foo']],
            ['foo', [], 'barfaabaz'],
            ['foo', [], 'barbazFOO'],
            ['foo', [], 'faabarbaz'],
            ['foo', [], 'baabazfaa'],
            ['foo', [], 'baafoofaa'],
            ['foo', ['bar'], 'foobaz'],
            ['foo', ['bar'], ['foo', 'baz']],
            ['1', [], [1, '1', 3]],
            ['1', [], [2, 3, 1]],
            // non-string inputs/values should not trigger warnings
            ['foo', [], 123],
            [123, [], 'foo'],
        ];
    }
}
