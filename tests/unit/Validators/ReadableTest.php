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
use stdClass;

#[Group('validator')]
#[CoversClass(Readable::class)]
final class ReadableTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(mixed $input): void
    {
        self::assertValidInput(new Readable(), $input);
    }

    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(mixed $input): void
    {
        self::assertInvalidInput(new Readable(), $input);
    }

    /** @return iterable<array{mixed}> */
    public static function providerForValidInput(): iterable
    {
        $file = self::fixture('valid-image.gif');

        return [
            [$file],
            [new SplFileInfo($file)],
            [StreamStub::create()],
        ];
    }

    /** @return iterable<array{mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        $file = self::fixture('invalid-image.gif');

        return [
            [$file],
            [new SplFileInfo($file)],
            [new stdClass()],
            [StreamStub::createUnreadable()],
        ];
    }
}
