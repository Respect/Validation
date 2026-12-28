<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Exceptions\InvalidValidatorException;
use Respect\Validation\Test\TestCase;

#[Group('validator')]
#[CoversClass(SubdivisionCode::class)]
final class SubdivisionCodeTest extends TestCase
{
    #[Test]
    public function should_not_accept_wrong_names_on_constructor(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage('"whatever" is not a supported country code');

        new SubdivisionCode('whatever');
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $countryCode, mixed $input): void
    {
        self::assertValidInput(new SubdivisionCode($countryCode), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $countryCode, mixed $input): void
    {
        self::assertInvalidInput(new SubdivisionCode($countryCode), $input);
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['AQ', null],
            ['BR', 'SP'],
            ['MV', '00'],
            ['US', 'CA'],
            ['YT', ''],
        ];
    }

    /** @return iterable<array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['BR', 'CA'],
            ['MV', 0],
            ['US', 'CE'],
        ];
    }
}
