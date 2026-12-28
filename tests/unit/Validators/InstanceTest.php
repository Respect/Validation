<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Danilo Benevides <danilobenevides01@gmail.com>
 * SPDX-FileContributor: Gabriel Caruso <carusogabriel34@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use ArrayIterator;
use ArrayObject;
use DateTime;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use SplFileInfo;
use stdClass;
use Traversable;

#[Group('validator')]
#[CoversClass(Instance::class)]
final class InstanceTest extends TestCase
{
    /** @param class-string $class */
    #[Test]
    #[DataProvider('providerForValidInput')]
    public function should_validate_valid_input(string $class, mixed $input): void
    {
        self::assertValidInput(new Instance($class), $input);
    }

    /** @param class-string $class */
    #[Test]
    #[DataProvider('providerForInvalidInput')]
    public function should_validate_invalid_input(string $class, mixed $input): void
    {
        self::assertInvalidInput(new Instance($class), $input);
    }

    /** @return iterable<array{class-string, mixed}> */
    public static function providerForValidInput(): iterable
    {
        return [
            [DateTime::class, new DateTime()],
            [Traversable::class, new ArrayObject()],
            [ArrayIterator::class, new ArrayIterator()],
        ];
    }

    /** @return iterable<array{class-string, mixed}> */
    public static function providerForInvalidInput(): iterable
    {
        return [
            [DateTime::class, ''],
            [Traversable::class, null],
            [SplFileInfo::class, new stdClass()],
        ];
    }
}
