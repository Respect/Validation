<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;

#[CoversClass(PropertyExists::class)]
final class PropertyExistsTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForScalarValues')]
    public function should_always_invalidate_non_object_values(mixed $input): void
    {
        self::assertInvalidInput(new PropertyExists('foo'), $input);
    }

    #[Test]
    #[DataProvider('providerForObjectsWithExistingProperties')]
    public function should_validate_existing_properties(string $propertyName, object $object): void
    {
        self::assertValidInput(new PropertyExists($propertyName), $object);
    }

    #[Test]
    #[DataProvider('providerForObjectsWithMissingProperties')]
    public function should_invalidate_missing_properties(string $propertyName, object $object): void
    {
        self::assertInvalidInput(new PropertyExists($propertyName), $object);
    }
}
