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
use ReflectionProperty;
use Respect\Validation\Test\Stubs\NestedAddress;
use Respect\Validation\Test\Stubs\WithClassTypedProperty;
use Respect\Validation\Test\Stubs\WithDnfUnionTypeNested;
use Respect\Validation\Test\Stubs\WithIntersectionTypeNested;
use Respect\Validation\Test\Stubs\WithUnionTypeNested;
use Respect\Validation\Test\Stubs\WithUntypedProperty;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Validators\Attributes;
use Respect\Validation\Validators\Given;
use Respect\Validation\Validators\ObjectType;

#[Group('rule')]
#[CoversClass(DeclaredTypeReflectionPropertyResolver::class)]
final class DeclaredTypePropertyResolverTest extends TestCase
{
    private DeclaredTypeReflectionPropertyResolver $resolver;

    protected function setUp(): void
    {
        $this->resolver = new DeclaredTypeReflectionPropertyResolver();
    }

    #[Test]
    public function should_return_attributes_for_non_builtin_named_type(): void
    {
        $property = new ReflectionProperty(WithClassTypedProperty::class, 'value');
        $attributes = new Attributes();

        $result = $this->resolver->resolve($property, [Attributes::class => $attributes]);

        self::assertCount(1, $result);
        self::assertSame($attributes, $result[0]);
    }

    #[Test]
    public function should_return_attributes_for_intersection_type(): void
    {
        $property = new ReflectionProperty(WithIntersectionTypeNested::class, 'address');
        $attributes = new Attributes();

        $result = $this->resolver->resolve($property, [Attributes::class => $attributes]);

        self::assertCount(1, $result);
        self::assertSame($attributes, $result[0]);
    }

    #[Test]
    public function should_return_single_given_validator_for_union_type(): void
    {
        $property = new ReflectionProperty(WithUnionTypeNested::class, 'address');
        $attributes = new Attributes();

        $result = $this->resolver->resolve($property, [Attributes::class => $attributes]);

        self::assertCount(1, $result);
        self::assertInstanceOf(Given::class, $result[0]);
        self::assertSame($attributes, $this->givenThen($result[0]));
        self::assertInstanceOf(ObjectType::class, $this->givenWhen($result[0]));
    }

    #[Test]
    public function should_return_single_given_validator_for_dnf_union_type(): void
    {
        $property = new ReflectionProperty(WithDnfUnionTypeNested::class, 'address');
        $attributes = new Attributes();

        $result = $this->resolver->resolve($property, [Attributes::class => $attributes]);

        self::assertCount(1, $result);
        self::assertInstanceOf(Given::class, $result[0]);
        self::assertSame($attributes, $this->givenThen($result[0]));
        self::assertInstanceOf(ObjectType::class, $this->givenWhen($result[0]));
    }

    #[Test]
    public function should_return_empty_for_builtin_only_union_type(): void
    {
        $object = new class {
            public string|int $value = 42;
        };
        $property = new ReflectionProperty($object, 'value');

        $result = $this->resolver->resolve($property, [Attributes::class => new Attributes()]);

        self::assertSame([], $result);
    }

    #[Test]
    public function should_return_empty_for_builtin_named_type(): void
    {
        $property = new ReflectionProperty(NestedAddress::class, 'street');

        $result = $this->resolver->resolve($property, [Attributes::class => new Attributes()]);

        self::assertSame([], $result);
    }

    #[Test]
    public function should_return_empty_when_property_has_no_declared_type(): void
    {
        $property = new ReflectionProperty(WithUntypedProperty::class, 'value');

        $result = $this->resolver->resolve($property, [Attributes::class => new Attributes()]);

        self::assertSame([], $result);
    }

    private function givenWhen(Given $given): mixed
    {
        return (new ReflectionProperty(Given::class, 'when'))->getValue($given);
    }

    private function givenThen(Given $given): mixed
    {
        return (new ReflectionProperty(Given::class, 'then'))->getValue($given);
    }
}
