<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Emmerson Siqueira <emmersonsiqueira@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use DateTime;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\InvalidValidatorException;
use Respect\Validation\Test\Stubs\CountableStub;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(Between::class)]
final class BetweenTest extends TestCase
{
    #[Test]
    public function minimum_value_should_not_be_greater_than_maximum_value(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage('Minimum cannot be less than or equals to maximum');

        new Between(10, 5);
    }

    #[Test]
    public function minimum_value_should_not_be_equals_to_maximum_value(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage('Minimum cannot be less than or equals to maximum');

        new Between(5, 5);
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $minValue, mixed $maxValue, mixed $input): void
    {
        self::assertValidInput(new Between($minValue, $maxValue), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $minValue, mixed $maxValue, mixed $input): void
    {
        self::assertInvalidInput(new Between($minValue, $maxValue), $input);
    }

    /** @return iterable<array{mixed, mixed, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [0, 1, 1],
            [0, 1, 0],
            [10, 20, 15],
            [10, 20, 20],
            [-10, 20, -5],
            [-10, 20, 0],
            ['a', 'z', 'j'],
            [new DateTime('yesterday'), new DateTime('tomorrow'), new DateTime('now')],
            [new CountableStub(1), new CountableStub(10), 5],
        ];
    }

    /** @return iterable<array{mixed, mixed, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [10, 20, ''],
            [10, 20, ''],
            [0, 1, 2],
            [0, 1, -1],
            [10, 20, 999],
            [-10, 20, -11],
            ['a', 'j', 'z'],
            [new DateTime('yesterday'), new DateTime('now'), new DateTime('tomorrow')],
            [new CountableStub(1), new CountableStub(10), 11],
        ];
    }
}
