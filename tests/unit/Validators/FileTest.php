<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Correa <danilosilva87@gmail.com>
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
use stdClass;

use const PHP_INT_MAX;

#[Group('validator')]
#[CoversClass(File::class)]
final class FileTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new File(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new File(), $input);
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'filename' => [__FILE__],
            'SplFileInfo' => [new SplFileInfo(self::fixture('valid-image.png'))],
            'SplFileObject' => [new SplFileObject(self::fixture('invalid-image.png'))],
        ];
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'directory' => [__DIR__],
            'object' => [new stdClass()],
            'array' => [[]],
            'invalid filename' => ['not-a-file-at-all'],
            'integer' => [PHP_INT_MAX],
            'float' => [1.222],
            'boolean true' => [true],
            'boolean false' => [false],
        ];
    }
}
