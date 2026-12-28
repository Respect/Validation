<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Tomasz Regdos <tomek@regdos.com>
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
#[CoversClass(Pesel::class)]
final class PeselTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Pesel(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Pesel(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [0x4EADCD168], // 0x4EADCD168 === 21120209256
            [49040501580],
            ['49040501580'],
            ['39012110375'],
            ['50083014540'],
            ['69090515504'],
            ['21120209256'],
            ['01320613891'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [null],
            [[]],
            [new stdClass()],
            ['1'],
            ['22'],
            ['PESEL'],
            ['0x4EADCD168'],
            ['PESEL123456'],
            ['690905155.4'],
            ['21120209251'],
            ['21120209250'],
            ['01320613890'],
            ["49040501580\n"],
        ];
    }
}
