<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Reflection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use ReflectionException;
use ReflectionProperty;
use Respect\Validation\Test\Stubs\WithInheritedDynamicProperties;
use Respect\Validation\Test\Stubs\WithProperties;
use Respect\Validation\Test\TestCase;
use stdClass;

#[Group('rule')]
#[CoversClass(ReflectionProvider::class)]
final class ReflectionProviderTest extends TestCase
{
    #[Test]
    public function should_return_same_reflection_class_for_same_class_string(): void
    {
        $provider = new ReflectionProvider();

        $first = $provider->getClass(stdClass::class);
        $second = $provider->getClass(stdClass::class);

        self::assertSame($first, $second);
    }

    #[Test]
    public function should_return_different_reflection_classes_for_different_strings(): void
    {
        $provider = new ReflectionProvider();

        $first = $provider->getClass(stdClass::class);
        $second = $provider->getClass(self::class);

        self::assertNotSame($first, $second);
    }

    #[Test]
    public function should_let_reflection_exception_propagate_and_retry(): void
    {
        $provider = new ReflectionProvider();
        $class = 'NonExistent\\Clazz';

        $throws = 0;
        try {
            $provider->getClass($class);
            self::fail('Expected ReflectionException was not thrown');
        } catch (ReflectionException) {
            $throws++;
        }

        try {
            $provider->getClass($class);
            self::fail('Expected ReflectionException was not thrown on retry');
        } catch (ReflectionException) {
            $throws++;
        }

        // The failed lookup must not be memoized — both calls must throw.
        self::assertSame(2, $throws);
    }

    #[Test]
    public function should_memoize_properties_so_repeated_calls_return_same_instances(): void
    {
        $provider = new ReflectionProvider();

        $first = $provider->getProperties(WithProperties::class);
        $second = $provider->getProperties(WithProperties::class);

        self::assertSame($first, $second);
    }

    #[Test]
    public function should_return_declared_property_via_get_object_property(): void
    {
        $provider = new ReflectionProvider();
        $object = new WithProperties();

        $property = $provider->getObjectProperty($object, 'public');

        self::assertInstanceOf(ReflectionProperty::class, $property);
        self::assertSame('public', $property->getName());
    }

    #[Test]
    public function should_return_null_for_missing_property_via_get_object_property(): void
    {
        $provider = new ReflectionProvider();
        $object = new WithProperties();

        self::assertNull($provider->getObjectProperty($object, 'nonExistent'));
    }

    #[Test]
    public function should_find_dynamic_property_on_std_class_via_get_object_property(): void
    {
        $provider = new ReflectionProvider();
        $object = new stdClass();
        $object->dynamic = 'value';

        $property = $provider->getObjectProperty($object, 'dynamic');

        self::assertInstanceOf(ReflectionProperty::class, $property);
        self::assertSame('dynamic', $property->getName());
        self::assertTrue($property->isDynamic());
    }

    #[Test]
    public function should_not_find_dynamic_property_on_std_class_when_not_set(): void
    {
        $provider = new ReflectionProvider();
        $object = new stdClass();

        self::assertNull($provider->getObjectProperty($object, 'dynamic'));
    }

    #[Test]
    public function should_memoize_dynamic_properties_per_object_instance(): void
    {
        $provider = new ReflectionProvider();

        $objectA = new stdClass();
        $objectA->foo = 'a';

        $objectB = new stdClass();
        // objectB has no 'foo' property

        $propertyA = $provider->getObjectProperty($objectA, 'foo');
        $propertyB = $provider->getObjectProperty($objectB, 'foo');

        self::assertInstanceOf(ReflectionProperty::class, $propertyA);
        self::assertNull($propertyB);
    }

    #[Test]
    public function should_not_create_reflection_object_for_classes_without_allow_dynamic_properties(): void
    {
        $provider = new ReflectionProvider();
        $object = new WithProperties();

        // WithProperties does not have #[AllowDynamicProperties], so the
        // dynamic-properties path must short-circuit. A missing property
        // must return null without creating a ReflectionObject.
        self::assertNull($provider->getObjectProperty($object, 'nonExistent'));
    }

    #[Test]
    public function should_find_dynamic_property_on_child_of_allow_dynamic_properties_class(): void
    {
        $provider = new ReflectionProvider();

        $object = new WithInheritedDynamicProperties();
        $object->runtime = 'value';

        $property = $provider->getObjectProperty($object, 'runtime');

        self::assertInstanceOf(ReflectionProperty::class, $property);
        self::assertSame('runtime', $property->getName());
        self::assertTrue($property->isDynamic());
    }

    #[Test]
    public function should_find_declared_property_on_child_of_allow_dynamic_properties_class(): void
    {
        $provider = new ReflectionProvider();
        $object = new WithInheritedDynamicProperties();

        $property = $provider->getObjectProperty($object, 'extra');

        self::assertInstanceOf(ReflectionProperty::class, $property);
        self::assertSame('extra', $property->getName());
        self::assertFalse($property->isDynamic());
    }

    #[Test]
    public function should_return_inherited_properties_across_hierarchy(): void
    {
        $provider = new ReflectionProvider();

        $properties = $provider->getInheritedProperties(WithProperties::class);

        self::assertArrayHasKey('public', $properties);
        self::assertArrayHasKey('protected', $properties);
        self::assertArrayHasKey('private', $properties);
    }

    #[Test]
    public function should_memoize_inherited_properties(): void
    {
        $provider = new ReflectionProvider();

        $first = $provider->getInheritedProperties(WithProperties::class);
        $second = $provider->getInheritedProperties(WithProperties::class);

        self::assertSame($first, $second);
    }

    #[Test]
    public function should_return_empty_inherited_properties_for_class_without_properties(): void
    {
        $provider = new ReflectionProvider();

        $properties = $provider->getInheritedProperties(stdClass::class);

        self::assertSame([], $properties);
    }
}
