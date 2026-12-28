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
use Respect\Validation\Test\TestCase;
use stdClass;

#[Group('validator')]
#[CoversClass(Regex::class)]
final class RegexTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $regex, mixed $input): void
    {
        self::assertValidInput(new Regex($regex), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $regex, mixed $input): void
    {
        self::assertInvalidInput(new Regex($regex), $input);
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['/^[a-z]+$/', 'wpoiur'],
            ['/^[a-z]+$/i', 'wPoiur'],
            ['/^[0-9]+$/i', 42],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['/^w+$/', 'w poiur'],
            ['/^w+$/', new stdClass()],
            ['/^w+$/', []],
        ];
    }
}
