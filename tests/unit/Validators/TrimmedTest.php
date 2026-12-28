<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(Trimmed::class)]
final class TrimmedTest extends TestCase
{
    /** @param array<string> $trimValues */
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(array $trimValues, mixed $input): void
    {
        self::assertValidInput(new Trimmed(...$trimValues), $input);
    }

    /** @param array<string> $trimValues */
    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(array $trimValues, mixed $input): void
    {
        self::assertInvalidInput(new Trimmed(...$trimValues), $input);
    }

    /** @return iterable<array{array<string>, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [[], 'foo'],
            [[], 'foo bar'],
            [[], "foo\tbar"],
            [[], ''],
            [['foo', 'bar'], 'bazqux'],
            [['foo', 'bar'], 'oofbarf'],
        ];
    }

    /** @return iterable<array{array<string>, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [[], ' foo'],
            [[], "foo\t"],
            [[], "\u{200B}foo"],
            [[], "foo\u{FEFF}"],
            [[], 123],
            [['foo', 'bar'], 'foobaz'],
            [['foo', 'bar'], 'bazbar'],
            [['foo', 'bar'], 'barbazfoo'],
        ];
    }
}
