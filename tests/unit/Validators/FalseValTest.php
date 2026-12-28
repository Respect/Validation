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

use function random_int;

use const PHP_INT_MAX;

#[Group('validator')]
#[CoversClass(FalseVal::class)]
final class FalseValTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new FalseVal(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new FalseVal(), $input);
    }

    /** @return iterable<string|int, array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'boolean false' => [false],
            'empty string' => [''],
            'integer 0' => [0],
            '0' => ['0'],
            'false' => ['false'],
            'FALSE' => ['FALSE'],
            'False' => ['False'],
            'no' => ['no'],
            'NO' => ['NO'],
            'No' => ['No'],
            'off' => ['off'],
            'OFF' => ['OFF'],
            'Off' => ['Off'],
        ];
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'boolean true' => [true],
            'integer bigger than 1' => [random_int(1, PHP_INT_MAX)],
            'integer-string bigger than 1' => [(string) random_int(1, PHP_INT_MAX)],
            'float bigger than 0' => [0.5],
            'true' => ['true'],
            'on' => ['on'],
            'yes' => ['yes'],
            'anything' => ['anything'],
            'empty array' => [[]],
            'object' => [new stdClass()],
        ];
    }
}
