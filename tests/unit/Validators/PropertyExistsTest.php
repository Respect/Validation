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
use Respect\Validation\Test\Stubs\WithDynamicProperties;
use Respect\Validation\Test\TestCase;
use stdClass;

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

    #[Test]
    public function it_should_validate_dynamic_property_on_std_class(): void
    {
        $object = new stdClass();
        $object->dynamic = 'value';

        self::assertValidInput(new PropertyExists('dynamic'), $object);
    }

    #[Test]
    public function it_should_validate_dynamic_property_on_allow_dynamic_properties_class(): void
    {
        $object = new WithDynamicProperties();
        $object->dynamic = 'value';

        self::assertValidInput(new PropertyExists('dynamic'), $object);
    }

    #[Test]
    public function it_should_validate_declared_property_on_allow_dynamic_properties_class(): void
    {
        $object = new WithDynamicProperties();

        self::assertValidInput(new PropertyExists('declared'), $object);
    }

    #[Test]
    public function it_should_invalidate_missing_property_on_std_class_with_other_dynamic_properties(): void
    {
        $object = new stdClass();
        $object->present = 'value';

        self::assertInvalidInput(new PropertyExists('missing'), $object);
    }
}
