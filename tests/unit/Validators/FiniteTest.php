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
use stdClass;

use function acos;

use const INF;
use const PHP_INT_MAX;

#[Group('validator')]
#[CoversClass(Finite::class)]
final class FiniteTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Finite(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Finite(), $input);
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'integer-string' => ['123456'],
            'float-string' => ['123.456'],
            'zero' => [0],
            'negative integer' => [PHP_INT_MAX * -1],
            'positive integer' => [PHP_INT_MAX],
            'positive float' => [1.3e100],
            'negative float' => [1.3e100 * -1],
        ];
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'empty' => [''],
            'not a number' => [acos(1.01)],
            'infinite' => [INF],
            'negative infinite' => [INF * -1],
            'array' => [[]],
            'object' => [new stdClass()],
            'null' => [null],
            'boolean false' => [false],
            'boolean true' => [true],
        ];
    }
}
