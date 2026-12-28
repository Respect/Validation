<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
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
#[CoversClass(StartsWith::class)]
final class StartsWithTest extends TestCase
{
    /** @param array<mixed> $startValues */
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $startValue, array $startValues, mixed $input): void
    {
        self::assertValidInput(new StartsWith($startValue, ...$startValues), $input);
    }

    /** @param array<mixed> $startValues */
    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $startValue, array $startValues, mixed $input): void
    {
        self::assertInvalidInput(new StartsWith($startValue, ...$startValues), $input);
    }

    /** @return iterable<array{mixed, array<mixed>, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['foo', [], ['foo', 'bar']],
            ['foo', [], 'foobarbaz'],
            ['foo', [], 'foobazfoo'],
            ['foo', ['bar'], 'barbaz'],
            ['foo', ['bar'], ['bar', 'baz']],
            ['1', [], ['1', 2, 3]],
        ];
    }

    /** @return iterable<array{mixed, array<mixed>, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [123, [], 123],
            ['foo', [], ''],
            ['bat', [], ['foo', 'bar']],
            ['foo', [], 'barfaabaz'],
            ['foo', [], 'FOObarbaz'],
            ['foo', [], 'faabarbaz'],
            ['foo', [], 'baabazfaa'],
            ['foo', [], 'baafoofaa'],
            ['foo', ['bar'], 'bazfoo'],
            ['foo', ['bar'], ['baz', 'foo']],
            ['1', [], [1, '1', 3]],
            ['1', [], [1, 2, 3]],
        ];
    }
}
