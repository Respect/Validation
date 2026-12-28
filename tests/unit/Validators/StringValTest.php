<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\Stubs\ToStringStub;
use Respect\Validation\Test\TestCase;
use stdClass;

use function tmpfile;

#[Group('validator')]
#[CoversClass(StringVal::class)]
final class StringValTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new StringVal(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new StringVal(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['6'],
            ['String'],
            [1.0],
            [42],
            [false],
            [true],
            [new ToStringStub('something')],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [[]],
            [
                static function (): void {
                },
            ],
            [new stdClass()],
            [null],
            [tmpfile()],
        ];
    }
}
