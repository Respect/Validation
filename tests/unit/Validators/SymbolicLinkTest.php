<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Gus Antoniassi <gus.antoniassi@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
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

use function tmpfile;

#[Group('validator')]
#[CoversClass(SymbolicLink::class)]
final class SymbolicLinkTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new SymbolicLink(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new SymbolicLink(), $input);
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'filename' => ['tests/fixtures/symbolic-link'],
            'SplFileInfo' => [new SplFileInfo('tests/fixtures/symbolic-link')],
            'SplFileObject' => [new SplFileObject('tests/fixtures/symbolic-link')],
        ];
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'no existing filename' => ['tests/fixtures/non-existing-symbolic-link'],
            'no existing SplFileInfo' => [new SplFileInfo('tests/fixtures/non-existing-symbolic-link')],
            'bool true' => [true],
            'bool false' => [false],
            'empty string' => [''],
            'array' => [[]],
            'resource' => [tmpfile()],
        ];
    }
}
