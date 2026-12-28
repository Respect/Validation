<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: David Meister <thedavidmeister@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use DateTime;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use stdClass;

use function mt_getrandmax;
use function mt_rand;
use function uniqid;

use const PHP_INT_MAX;

#[Group('validator')]
#[CoversClass(Factor::class)]
final class FactorTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(int $dividend, mixed $input): void
    {
        self::assertValidInput(new Factor($dividend), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(int $dividend, mixed $input): void
    {
        self::assertInvalidInput(new Factor($dividend), $input);
    }

    /** @return iterable<string, array{int, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            '1 is factor 1' => [1, 1],
            '1 is factor 2' => [2, 1],
            '3 is factor 3' => [3, 3],
            '4 is factor 2' => [4, 2],
            '4 is factor 4' => [4, 4],
            '5 is factor 1' => [5, 1],
            '5 is factor 5' => [5, 5],
            '6 is factor 1' => [6, 1],
            '6 is factor 2' => [6, 2],
            '0 is factor 0' => [0, 0],
            '0 is factor 1' => [0, 1],
            '0 is factor mt_rand()' => [0, mt_rand()],
            '-0 is factor 1' => [-0, 1],
            '-6 is factor 2' => [-6, 2],
            '-3 is factor 3' => [-3, 3],
            '-5 is factor 1' => [-5, 1],
            '-0 is factor mt_rand' => [-0, mt_rand()],
            '-5 is factor -1' => [-5, -1],
            '-6 is factor -1' => [-6, -1],
            '-3 is factor -3' => [-3, -3],
            '-0 is factor -mt_rand()' => [-0, -mt_rand()],
            '6 is factor \'1\'' => [6, '1'],
            '6 is factor \'2\'' => [6, '2'],
            '4 is factor 2.00' => [4, 2.0],
            '-0 is factor -5.000000' => [-0, -5.000000],
            '-0 is factor (float) - mt_rand()' => [-0, (float) -mt_rand()],
        ];
    }

    /** @return iterable<string, array{int, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            '3 is not factor 2' => [3, 2],
            '4 is not factor 3' => [4, 3],
            '5 is not factor 2' => [5, 2],
            '5 is not factor 3' => [5, 3],
            '5 is not factor 4' => [5, 4],
            '1 is not factor 0' => [1, 0],
            '2 is not factor 0' => [2, 0],
            '-2 is not factor 0' => [-2, 0],
            '-5 is not factor 4' => [-5, 4],
            '-4 is not factor 3' => [-4, 3],
            '-3 is not factor -2' => [-3, -2],
            '-5 is not factor -2' => [-5, -2],
            '-2 is not factor -0' => [-2, -0],
            '-2 is not factor \'-0.0000\'' => [-2, '-0.0000'],
            '-2 is not factor 0.00' => [-2, 0.00],
            '3 is not factor 2.0' => [3, 2.0],
            '5 is not factor 2.000000' => [5, 2.000000],
            'mt_rand is not factor 0.5' => [mt_rand(), 0.5],
            'mt_rand is not factor 1.5' => [mt_rand(), 1.5],
            'mt_rand is not factor -0.5' => [mt_rand(), -0.5],
            'mt_rand is not factor -1.5' => [mt_rand(), -1.5],
            'mt_rand is not factor PHP_INT_MAX + 1' => [mt_rand(), PHP_INT_MAX + 1],
            'mt_rand is not factor calc' => [mt_rand(), mt_rand(1, mt_getrandmax() - 1) / mt_getrandmax()],
            'mt_rand is not factor -calc' => [
                mt_rand(),
                -(mt_rand(1, mt_getrandmax() - 1) / mt_getrandmax()),
            ],
            'mt_rand is not factor \'a\'' => [mt_rand(), 'a'],
            'mt_rand is not factor \'foo\'' => [mt_rand(), 'foo'],
            'mt_rand is not factor uniqid(\'a\')' => [mt_rand(), uniqid('a')],
            'mt_rand is not factor []' => [mt_rand(), []],
            'mt_rand is not factor stdClass' => [mt_rand(), new stdClass()],
            'mt_rand is not factor Datetime' => [mt_rand(), new DateTime()],
            'mt_rand is not factor null' => [mt_rand(), null],
            'mt_rand is not factor true' => [mt_rand(), true],
            'mt_rand is not factor false' => [mt_rand(), false],
            '6 is not factor \'1\' with trailing newline' => [6, "1\n"],
        ];
    }
}
