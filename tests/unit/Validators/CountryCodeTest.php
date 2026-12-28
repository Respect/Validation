<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Felipe Martins <me@fefas.net>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: William Espindola <oi@williamespindola.com.br>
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
#[CoversClass(CountryCode::class)]
final class CountryCodeTest extends TestCase
{
    #[Test]
    public function should_throws_exception_when_invalid_format(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage(
            '"whatever" is not a valid set for ISO 3166-1 (Available: "alpha-2", "alpha-3", and "numeric")',
        );

        // @phpstan-ignore-next-line
        new CountryCode('whatever');
    }

    /** @param 'alpha-2'|'alpha-3'|'numeric' $set */
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $set, mixed $input): void
    {
        self::assertValidInput(new CountryCode($set), $input);
    }

    /** @param 'alpha-2'|'alpha-3'|'numeric' $set */
    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $set, mixed $input): void
    {
        self::assertInvalidInput(new CountryCode($set), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInputWithDefaultSet')]
    public function should_validate_invalid_input_with_default_set(mixed $input): void
    {
        self::assertInvalidInput(new CountryCode(), $input);
    }

    /** @return iterable<array{'alpha-2'|'alpha-3'|'numeric', mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['alpha-2', 'BR'],
            ['alpha-3', 'BRA'],
            ['numeric', '076'],
            ['alpha-2', 'DE'],
            ['alpha-3', 'DEU'],
            ['numeric', '276'],
            ['alpha-2', 'US'],
            ['alpha-3', 'USA'],
            ['numeric', '840'],
        ];
    }

    /** @return iterable<array{'alpha-2'|'alpha-3'|'numeric', mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['alpha-2', 'USA'],
            ['alpha-3', 'US'],
            ['numeric', '000'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInputWithDefaultSet(): iterable
    {
        return [
            [[]],
            ['ca'],
        ];
    }
}
