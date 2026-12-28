<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Jayson Reis <santosdosreis@gmail.com>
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
#[CoversClass(Cnpj::class)]
final class CnpjTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Cnpj(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Cnpj(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['32.063.364/0001-07'],
            ['24.663.454/0001-00'],
            ['57.535.083/0001-30'],
            ['24.760.428/0001-09'],
            ['27.355.204/0001-00'],
            ['36.310.327/0001-07'],
            ['12.ABC.345/01DE-35'],
            ['12.ABC.345/01DE_35'],
            ['38175021000110'],
            ['37550610000179'],
            ['12774546000189'],
            ['77456211000168'],
            ['02023077000102'],
            ['12ABC34501DE35'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['12.345.678/9012-34'],
            ['11.111.111/1111-11'],
            ['00000000000000'],
            ['11111111111111'],
            ['22222222222222'],
            ['33333333333333'],
            ['44444444444444'],
            ['55555555555555'],
            ['66666666666666'],
            ['77777777777777'],
            ['88888888888888'],
            ['99999999999999'],
            ['12345678900123'],
            ['99299929384987'],
            ['84434895894444'],
            ['44242340000000'],
            ['1'],
            ['22'],
            ['123'],
            ['992999999999929384'],
            ['99-010-0.'],
            [null],
            ['12ABC34501DE00'],
            ['12ABC34501DEFG'],
        ];
    }
}
