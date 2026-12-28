<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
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

use function mb_convert_encoding;

#[Group('validator')]
#[CoversClass(Charset::class)]
final class CharsetTest extends TestCase
{
    #[Test]
    public function should_throws_exception_when_charset_is_not_valid(): void
    {
        $this->expectException(InvalidValidatorException::class);
        $this->expectExceptionMessage('Invalid charset provided: "UTF-9"');

        new Charset('UTF-8', 'UTF-9');
    }

    /** @param array<string> $charsets */
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $charset, array $charsets, mixed $input): void
    {
        self::assertValidInput(new Charset($charset, ...$charsets), $input);
    }

    /** @param array<string> $charsets */
    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $charset, array $charsets, mixed $input): void
    {
        self::assertInvalidInput(new Charset($charset, ...$charsets), $input);
    }

    /** @return iterable<array{string, array<string>, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            ['UTF-8', [], ''],
            ['ISO-8859-1', [], mb_convert_encoding('açaí', 'ISO-8859-1')],
            ['UTF-8', ['ASCII'], 'strawberry'],
            ['ASCII', [], mb_convert_encoding('strawberry', 'ASCII')],
            ['UTF-8', [], '日本国'],
            ['ISO-8859-1', ['EUC-JP'], '日本国'],
            ['UTF-8', [], 'açaí'],
            ['ISO-8859-1', [], 'açaí'],
        ];
    }

    /** @return iterable<array{string, array<string>, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            ['ASCII', [], '日本国'],
            ['ASCII', [], 'açaí'],
        ];
    }
}
