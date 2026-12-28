<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Nawarian <nickolas@phpsp.org.br>
 * SPDX-FileContributor: William Espindola <oi@williamespindola.com.br>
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
#[CoversClass(Contains::class)]
final class ContainsTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $containsValue, mixed $input): void
    {
        self::assertValidInput(new Contains($containsValue), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $containsValue, mixed $input): void
    {
        self::assertInvalidInput(new Contains($containsValue), $input);
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['foo', ['bar', 'foo']],
            ['foo', ['fool', 'foo']],
            ['foo', 'foobazfoO'],
            ['foo', 'barbazfoo'],
            ['foo', 'foobazfoo'],
            ['1', [2, 3, '1']],
            ['1', [2, 3, (string) 1]],
            ['1', [2, 3, '1']],
            [1, [2, 3, 1]],
        ];
    }

    /** @return iterable<array{mixed, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['foo', 'barbazFOO'],
            ['1', [2, 3, 1]],
            ['', 'abc'],
            [null, null],
            [null, []],
            [new stdClass(), new stdClass()],
            ['foo', ''],
            ['bat', ['bar', 'foo']],
            ['foo', 'barfaabaz'],
            ['foo', 'faabarbaz'],
            ['bat', ['BAT', 'foo']],
            ['bat', ['BaT', 'Batata']],
            [1, ['1', 2, 3]],
        ];
    }
}
