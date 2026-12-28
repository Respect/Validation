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
use Respect\Validation\Test\TestCase;
use SplFileInfo;
use SplFileObject;
use stdClass;

use function dir;

#[Group('validator')]
#[CoversClass(Directory::class)]
final class DirectoryTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Directory(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Directory(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [__DIR__],
            [new SplFileInfo(__DIR__)],
            [dir(__DIR__)],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [new SplFileInfo(__FILE__)],
            [new SplFileObject(__FILE__)],
            [''],
            [__FILE__],
            [new stdClass()],
            [[__DIR__]],
        ];
    }
}
