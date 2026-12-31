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
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\Stubs\WithDynamicProperties;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Test\Validators\Stub;
use stdClass;

#[Group('validator')]
#[CoversClass(PropertyOptional::class)]
final class PropertyOptionalTest extends TestCase
{
    #[Test]
    #[DataProvider('providerForScalarValues')]
    public function should_always_validate_non_object_values(mixed $input): void
    {
        self::assertValidInput(new PropertyOptional('foo', Stub::daze()), $input);
    }

    #[Test]
    #[DataProvider('providerForObjectsWithMissingProperties')]
    public function should_always_validate_missing_properties(string $propertyName, object $object): void
    {
        self::assertValidInput(new PropertyOptional($propertyName, Stub::daze()), $object);
    }

    #[Test]
    #[DataProvider('providerForObjectsWithExistingProperties')]
    public function should_validate_existing_properties_with_wrapped_rule(string $propertyName, object $object): void
    {
        self::assertValidInput(new PropertyOptional($propertyName, Stub::pass(1)), $object);
    }

    #[Test]
    #[DataProvider('providerForObjectsWithExistingProperties')]
    public function should_invalidate_existing_properties_with_wrapped_rule(string $propertyName, object $object): void
    {
        self::assertInvalidInput(new PropertyOptional($propertyName, Stub::fail(1)), $object);
    }

    #[Test]
    public function should_validate_property_with_the_wrapped_rule(): void
    {
        $object = new stdClass();
        $object->foo = 'bar';

        $wrapped = Stub::pass(1);

        $validator = new PropertyOptional('foo', $wrapped);
        $validator->evaluate($object);

        self::assertEquals([$object->foo], $wrapped->inputs);
    }

    #[Test]
    public function it_should_validate_dynamic_property_on_std_class(): void
    {
        $object = new stdClass();
        $object->dynamic = 'value';

        $wrapped = Stub::pass(1);

        $validator = new PropertyOptional('dynamic', $wrapped);
        $validator->evaluate($object);

        self::assertEquals(['value'], $wrapped->inputs);
    }

    #[Test]
    public function it_should_validate_dynamic_property_on_allow_dynamic_properties_class(): void
    {
        $object = new WithDynamicProperties();
        $object->dynamic = 'value';

        $wrapped = Stub::pass(1);

        $validator = new PropertyOptional('dynamic', $wrapped);
        $validator->evaluate($object);

        self::assertEquals(['value'], $wrapped->inputs);
    }
}
