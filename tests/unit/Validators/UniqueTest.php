<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Krzysztof Śmiałek <admin@avensome.net>
 * SPDX-FileContributor: Paul Karikari <paulkarikari1@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(Unique::class)]
final class UniqueTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Unique(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Unique(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [[]],
            [[1, 2, 3]],
            [[true, false]],
            [['alpha', 'beta', 'gamma', 'delta']],
            [[0, 2.71, 3.14]],
            [[[], ['str'], [1]]],
            [[(object) ['key' => 'value'], (object) ['other_key' => 'value']]],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['test'],
            [[1, 2, 2, 3]],
            [[1, 2, 3, 1]],
            [[true, false, false]],
            [['alpha', 'beta', 'gamma', 'delta', 'beta']],
            [[0, 3.14, 2.71, 3.14]],
            [[[], [1], [1]]],
            [[(object) ['key' => 'value'], (object) ['key' => 'value']]],
            [[1, true, 'test']], // PHP's array_unique treats 1 and true as equal
        ];
    }
}
