<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Emmerson Siqueira <emmersonsiqueira@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

use function chr;

#[Group('validator')]
#[CoversClass(Printable::class)]
final class PrintableTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $additionalChars, mixed $input): void
    {
        self::assertValidInput(new Printable($additionalChars), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $additionalChars, mixed $input): void
    {
        self::assertInvalidInput(new Printable($additionalChars), $input);
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['', ' '],
            ['', 'LKA#@%.54'],
            ['', 'foobar'],
            ['', '16-50'],
            ['', '123'],
            ['', 'foo bar'],
            ['', '#$%&*_'],
            ["\t\n", "\t\n "],
            ["\v\r", "\v\r "],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['', ''],
            ['', null],
            ['', 'foo' . chr(7) . 'bar'],
            ['', 'foo' . chr(10) . 'bar'],
        ];
    }
}
