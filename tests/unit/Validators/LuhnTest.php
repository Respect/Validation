<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Aleksandr Gorshkov <mazanax@yandex.ru>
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
use Respect\Validation\Test\TestCase;
use stdClass;

#[Group('validator')]
#[CoversClass(Luhn::class)]
final class LuhnTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Luhn(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Luhn(), $input);
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            '17 digits string' => ['2222400041240011'],
            '16 digits string' => ['340316193809364'],
            'integer' => [6011000990139424],
        ];
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'invalid string' => ['2222400041240021'],
            'invalid integer' => [340316193809334],
            'float' => [222240004124001.1],
            'boolean true' => [true],
            'boolean false' => [false],
            'empty' => [''],
            'object' => [new stdClass()],
            'array' => [[2222400041240011]],
        ];
    }
}
