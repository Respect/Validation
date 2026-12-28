<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Bruno Koga <brunokoga187@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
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

#[Group('validator')]
#[CoversClass(Pis::class)]
final class PisTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Pis(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Pis(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['120.4454.683-5'],
            ["120.4454.683-5\n"],
            ['120.8995.084-8'],
            ['120.5146.8577'],
            ['120.01842459'],
            ['1.2.0.7.9.8.1.6.7.8.2'],
            ['12044546835'],
            ['12089950848'],
            ['12051468577'],
            ['12001842459'],
            ['12079816782'],
            [12079816782],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [''],
            ['000.0000.000-0'],
            ['111.2222.444-5'],
            ['999999999.99'],
            ['8.8.8.8.8.8.8.8.8.8.8'],
            ['693-3129-110-1'],
            ['698.1131-111.2'],
            ['11111111111'],
            ['22222222222'],
            ['12345678901'],
            ['99299929384'],
            ['84434895894'],
            ['44242340002'],
            ['1'],
            ['22'],
            ['123'],
            ['992999999999929384'],
            [false],
            [[]],
            [new stdClass()],
        ];
    }
}
