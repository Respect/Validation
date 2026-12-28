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

#[Group('validator')]
#[CoversClass(Extension::class)]
final class ExtensionTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $extension, mixed $input): void
    {
        self::assertValidInput(new Extension($extension), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $extension, mixed $input): void
    {
        self::assertInvalidInput(new Extension($extension), $input);
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'txt' => ['txt', 'filename.txt'],
            'jpg' => ['jpg', 'filename.jpg'],
            'inc' => ['inc', 'filename.inc'],
            'bz2' => ['bz2', 'filename.foo.bar.bz2'],
            'php' => ['php', new SplFileInfo(__FILE__)],
            'png' => ['png', self::fixture('valid-image.png')],
            'gif' => ['gif', self::fixture('valid-image.gif')],
            'file-invalid' => ['png', self::fixture('invalid-image.png')],
        ];
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'jpg' => ['jpg', 'filename.txt'],
            'txt' => ['txt', 'filename.jpg'],
            'bz2' => ['bz2', 'filename.inc.php'],
            'js' => ['js', 'filename.foo.bar.bz2'],
            'php' => ['php', [__FILE__]],
            'mp3' => ['mp3', 999],
            'gif' => ['gif', ''],
            'doc' => ['doc', null],
        ];
    }
}
