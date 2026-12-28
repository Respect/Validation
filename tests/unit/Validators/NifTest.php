<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Julián Gutiérrez <juliangut@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use stdClass;

use function stream_context_create;

#[Group(' rule')]
#[CoversClass(Nif::class)]
final class NifTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Nif(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Nif(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            // DNI
            ['71110316C'],
            ['99977944A'],
            ['70963442R'],
            ['49294492H'],
            ['11381116A'],

            // NIE
            ['X0425894A'],
            ['Y4819664M'],
            ['Y7407711T'],
            ['Y1168744J'],
            ['Y1168744J'],

            // CIF
            ['B56109770'],
            ['A56109770'],
            ['E05172861'],
            ['H56109770'],
            ['V8002614I'],
            ['V80026149'],
            ['F3148958F'],
            ['F31489586'],
            ['R1332622H'],
            ['S1332622H'],
            ['Q6771656C'],
            ['Q8703717B'],
            ['N6771656C'],
            ['P6437358B'],
            ['W9188340E'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            // DNI
            ['71110316c'],
            ['36822315D'],
            ['43901481F'],
            ['67931854U'],
            ['20890122T'],
            ['28799818A'],

            // NIE
            ['x0425894a'],
            ['Y3012039X'],
            ['Z2448415H'],
            ['Y7225582L'],
            ['Y9613245P'],
            ['X3155250B'],

            // CIF
            ['Q67716563'],
            ['B5610977J'],
            ['R13326228'],
            ['B56109771'],
            ['v8002614i'],
            ['C0325664D'],
            ['R27038239'],
            ['P6437358A'],
            ['W9188340B'],
            ['E05172860'],

            // No regex match
            [''],
            ['I05172860'],
            ['T2448415H'],
            ["71110316C\n"],

            // Weird types
            [[]],
            [true],
            [1],
            [0.5],
            [null],
            [new stdClass()],
            [stream_context_create()],
        ];
    }
}
