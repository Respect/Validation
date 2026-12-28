<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Justin Hook <justinhook88@yahoo.co.uk>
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
#[CoversClass(CurrencyCode::class)]
final class CurrencyCodeTest extends TestCase
{
    #[Test]
    public function should_throws_exception_when_invalid_format(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage(
            '"whatever" is not a valid set for ISO 4217 (Available: "alpha-3" and "numeric")',
        );

        // @phpstan-ignore-next-line
        new CurrencyCode('whatever');
    }

    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new CurrencyCode(), $input);
    }

    /** @param 'alpha-3'|'numeric' $set */
    #[Test]
    #[DataProvider('providerForValidInputWithSet')]
    public function should_validate_valid_input_with_set(string $set, mixed $input): void
    {
        self::assertValidInput(new CurrencyCode($set), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new CurrencyCode(), $input);
    }

    /** @param 'alpha-3'|'numeric' $set */
    #[Test]
    #[DataProvider('providerForInvalidInputWithSet')]
    public function should_validate_invalid_input_with_set(string $set, mixed $input): void
    {
        self::assertInvalidInput(new CurrencyCode($set), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['EUR'],
            ['GBP'],
            ['XAU'],
            ['XBA'],
            ['XXX'],
        ];
    }

    /** @return iterable<array{'alpha-3'|'numeric', mixed}> */
    public static function providerForValidInputWithSet(): iterable
    {
        return [
            ['numeric', '978'],
            ['numeric', '826'],
            ['numeric', '959'],
            ['numeric', '955'],
            ['numeric', '999'],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [''],
            ['BTC'],
            ['GGP'],
            ['USA'],
        ];
    }

    /** @return iterable<array{'alpha-3'|'numeric', mixed}> */
    public static function providerForInvalidInputWithSet(): iterable
    {
        return [
            ['numeric', '123'],
        ];
    }
}
