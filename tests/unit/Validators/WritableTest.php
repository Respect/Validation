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
use Respect\Validation\Test\Stubs\StreamStub;
use Respect\Validation\Test\TestCase;
use SplFileInfo;
use SplFileObject;
use stdClass;

use function chmod;

#[Group('validator')]
#[CoversClass(Writable::class)]
final class WritableTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Writable(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Writable(), $input);
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        $filename = self::fixture('valid-image.png');
        $directory = self::fixture();

        chmod($filename, 0644);
        chmod($directory, 0755);

        return [
            'writable file' => [$filename],
            'writable directory' => [$directory],
            'writable SplFileInfo file' => [new SplFileInfo($filename)],
            'writable SplFileObject file' => [new SplFileObject($filename)],
            'writable PSR-7 stream' => [StreamStub::create()],
        ];
    }

    /** @return iterable<string, array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        $filename = self::fixture('non-writable');

        chmod($filename, 0555);

        return [
            'unwritable PSR-7 stream' => [StreamStub::createUnwritable()],
            'unwritable filename' => [$filename],
            'unwritable SplFileInfo file' => [new SplFileInfo($filename)],
            'unwritable SplFileObject file' => [new SplFileObject($filename)],
            'invalid filename' => ['/path/of/a/valid/writable/file.txt'],
            'empty string' => [''],
            'boolean true' => [true],
            'boolean false' => [false],
            'integer' => [123456],
            'float' => [1.1111],
            'instance of stdClass' => [new stdClass()],
            'array' => [[]],
        ];
    }
}
