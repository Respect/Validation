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
use Respect\Validation\Test\Validators\Stub;
use stdClass;

#[Group('validator')]
#[CoversClass(Satisfies::class)]
final class SatisfiesTest extends TestCase
{
    /** @param array<mixed> $arguments */
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(callable $callback, array $arguments, mixed $input): void
    {
        self::assertValidInput(new Satisfies($callback, ...$arguments), $input);
    }

    /** @param array<mixed> $arguments */
    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(callable $callback, array $arguments, mixed $input): void
    {
        self::assertInvalidInput(new Satisfies($callback, ...$arguments), $input);
    }

    /** @return iterable<array{callable, array<mixed>, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['is_a', ['stdClass'], new stdClass()],
            [[Stub::pass(1), 'isValid'], [], 'test'],
            ['is_string', [], 'test'],
            [
                static function () {
                    return true;
                },
                [],
                'wpoiur',
            ],
        ];
    }

    /** @return iterable<array{callable, array<mixed>, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [
                static function () {
                    return false;
                },
                [],
                'w poiur',
            ],
            [
                static function () {
                    return false;
                },
                [],
                '',
            ],
        ];
    }
}
