<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Resolvers;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use ReflectionClass;
use Respect\Validation\Reflection\ReflectionProvider;
use Respect\Validation\Test\Stubs\StubReflectionPropertyResolver;
use Respect\Validation\Test\Stubs\WithAttributes;
use Respect\Validation\Test\Stubs\WithMixedProperty;
use Respect\Validation\Test\Stubs\WithNullableNestedAttributes;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Validators\Attributes;
use Respect\Validation\Validators\NullOr;
use Respect\Validation\Validators\Property;
use Respect\Validation\Validators\StringType;

#[Group('rule')]
#[CoversClass(PropertiesReflectionClassResolver::class)]
final class PropertiesClassResolverTest extends TestCase
{
    #[Test]
    public function should_return_empty_when_no_properties_have_validators(): void
    {
        $resolver = new PropertiesReflectionClassResolver(new StubReflectionPropertyResolver(), new ReflectionProvider());
        $class = new ReflectionClass(WithMixedProperty::class);

        $result = $resolver->resolve($class, [Attributes::class => new Attributes()]);

        self::assertSame([], $result);
    }

    #[Test]
    public function should_return_property_validators_for_each_resolved_property(): void
    {
        $resolver = new PropertiesReflectionClassResolver(new StubReflectionPropertyResolver(new StringType()), new ReflectionProvider());
        $class = new ReflectionClass(WithMixedProperty::class);

        $result = $resolver->resolve($class, [Attributes::class => new Attributes()]);

        self::assertCount(1, $result);
        self::assertInstanceOf(Property::class, $result[0]);
    }

    #[Test]
    public function should_wrap_in_null_or_when_property_allows_null(): void
    {
        $resolver = new PropertiesReflectionClassResolver(new StubReflectionPropertyResolver(new StringType()), new ReflectionProvider());
        // WithNullableNestedAttributes has a nullable `address` property.
        $class = new ReflectionClass(WithNullableNestedAttributes::class);

        $result = $resolver->resolve($class, [Attributes::class => new Attributes()]);

        self::assertCount(2, $result);
        self::assertInstanceOf(Property::class, $result[0]);
        self::assertInstanceOf(Property::class, $result[1]);

        $reflection = new ReflectionClass(Property::class);
        $validatorProp = $reflection->getProperty('validator');

        $firstValidator = $validatorProp->getValue($result[0]);
        $secondValidator = $validatorProp->getValue($result[1]);

        // Non-null property: validator is the inner rule directly (a Reducer
        // wrapping StringType); nullable property: validator is NullOr.
        self::assertNotInstanceOf(NullOr::class, $firstValidator);
        self::assertInstanceOf(NullOr::class, $secondValidator);
    }

    #[Test]
    public function should_walk_parent_class_properties(): void
    {
        $resolver = new PropertiesReflectionClassResolver(new StubReflectionPropertyResolver(new StringType()), new ReflectionProvider());
        // WithAttributes extends ParentWithAttributes, both declare properties.
        $class = new ReflectionClass(WithAttributes::class);

        $result = $resolver->resolve($class, [Attributes::class => new Attributes()]);

        // name, birthdate (child) + email, phone, address (parent) = 5.
        self::assertCount(5, $result);
    }
}
