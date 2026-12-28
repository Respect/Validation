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

use function random_int;
use function tmpfile;

use const PHP_INT_MAX;

#[Group('validator')]
#[CoversClass(Mimetype::class)]
final class MimetypeTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $mimetype, mixed $input): void
    {
        self::assertValidInput(new Mimetype($mimetype), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $mimetype, mixed $input): void
    {
        self::assertInvalidInput(new Mimetype($mimetype), $input);
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            'image/png' => ['image/png', 'tests/fixtures/valid-image.png'],
            'image/gif' => ['image/gif', 'tests/fixtures/valid-image.gif'],
            'image/jpeg' => ['image/jpeg', 'tests/fixtures/valid-image.jpg'],
            'text/plain' => ['text/plain', 'tests/fixtures/executable'],
            'SplFileInfo' => ['image/png', new SplFileInfo('tests/fixtures/valid-image.png')],
            'SplFileObject' => ['image/png', new SplFileObject('tests/fixtures/valid-image.png')],
        ];
    }

    /** @return iterable<string, array{string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            'invalid file' => ['image/png', 'tests/fixtures/invalid-image.png'],
            'mismatch' => ['image/gif', 'tests/fixtures/valid-image.png'],
            'directory' => ['application/octet-stream', __DIR__],
            'boolean' => ['application/octet-stream', true],
            'array' => ['application/octet-stream', [__FILE__]],
            'integer' => ['application/octet-stream', random_int(1, PHP_INT_MAX)],
            'float' => ['application/octet-stream', random_int(1, 9) / 10],
            'null' => ['application/octet-stream', null],
            'resource' => ['application/octet-stream', tmpfile()],
        ];
    }
}
