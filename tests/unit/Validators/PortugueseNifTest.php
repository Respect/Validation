<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Gonçalo Andrade <goncalo.andrade@premium-minds.com>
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

use function stream_context_create;

#[Group('validator')]
#[CoversClass(PortugueseNif::class)]
final class PortugueseNifTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new PortugueseNif(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new PortugueseNif(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['124885446'],
            ['296981079'],
            ['372697216'],
            ['452536910'],
            ['547512104'],
            ['600481093'],
            ['709060548'],
            ['748501746'],
            ['755231872'],
            ['712993010'],
            ['726086193'],
            ['774001437'],
            ['787667560'],
            ['796553823'],
            ['839697350'],
            ['909339260'],
            ['912534087'],
            ['982150148'],
            ['990402509'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            // Check digit is wrong
            ['429468882'],
            ['739468882'],
            ['939468882'],
            ['129468882'],
            ['220005245'],
            ['389684008'],
            ['454438148'],
            ['504116863'],
            ['671236496'],
            ['703830557'],
            ['743373410'],
            ['750701191'],
            ['710147053'],
            ['725277167'],
            ['777722796'],
            ['784431824'],
            ['798137629'],
            ['801391192'],
            ['907147885'],
            ['911864617'],
            ['983401988'],
            ['995934101'],

            // Invalid formats
            ['ABC885446'],
            ['29698107'],
            ['3726972165'],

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
