<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Benevides <danilobenevides01@gmail.com>
 * SPDX-FileContributor: Emmerson Siqueira <emmersonsiqueira@gmail.com>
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
#[CoversClass(LanguageCode::class)]
final class LanguageCodeTest extends TestCase
{
    #[Test]
    public function should_throw_an_exception_when_set_is_invalid(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage(
            '"whatever" is not a valid set for ISO 639-3 (Available: "alpha-2" and "alpha-3")',
        );

        // @phpstan-ignore-next-line
        new LanguageCode('whatever');
    }

    /** @param 'alpha-2'|'alpha-3' $set */
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $set, mixed $input): void
    {
        self::assertValidInput(new LanguageCode($set), $input);
    }

    /** @param 'alpha-2'|'alpha-3' $set */
    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $set, mixed $input): void
    {
        self::assertInvalidInput(new LanguageCode($set), $input);
    }

    /** @return iterable<string, array{'alpha-2'|'alpha-3', mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'alpha-2: en' => ['alpha-2', 'en'],
            'alpha-2: it' => ['alpha-2', 'it'],
            'alpha-2: la' => ['alpha-2', 'la'],
            'alpha-2: pt' => ['alpha-2', 'pt'],
            'alpha-3: eng' => ['alpha-3', 'eng'],
            'alpha-3: ita' => ['alpha-3', 'ita'],
            'alpha-3: lat' => ['alpha-3', 'lat'],
            'alpha-3: por' => ['alpha-3', 'por'],
        ];
    }

    /** @return iterable<string, array{'alpha-2'|'alpha-3', mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'alpha-2: alpha-3 code' => ['alpha-2', 'por'],
            'alpha-2: boolean' => ['alpha-2', false],
            'alpha-2: empty array' => ['alpha-2', []],
            'alpha-2: empty' => ['alpha-2', ''],
            'alpha-2: null' => ['alpha-2', null],
            'alpha-3: alpha-2 code' => ['alpha-3', 'pt'],
            'alpha-3: boolean' => ['alpha-3', true],
            'alpha-3: empty array' => ['alpha-3', []],
            'alpha-3: empty' => ['alpha-3', ''],
            'alpha-3: null' => ['alpha-3', ''],
        ];
    }
}
