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
use Respect\Validation\Test\Stubs\StubReflectionPropertyResolver;
use Respect\Validation\Test\Stubs\WithClassTypedProperty;
use Respect\Validation\Test\Stubs\WithMixedProperty;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Validators\Attributes;
use Respect\Validation\Validators\IntType;
use Respect\Validation\Validators\NullOr;
use Respect\Validation\Validators\StringType;

#[Group('rule')]
#[CoversClass(CompositeReflectionPropertyResolver::class)]
final class CompositePropertyResolverTest extends TestCase
{
    private ReflectionProperty $property;

    private ReflectionProperty $classTypedProperty;

    private Attributes $attributes;

    protected function setUp(): void
    {
        $object = new WithMixedProperty();
        $this->property = new ReflectionProperty($object::class, 'value');
        $this->classTypedProperty = new ReflectionProperty(WithClassTypedProperty::class, 'value');
        $this->attributes = new Attributes();
    }

    #[Test]
    public function should_return_empty_when_no_resolvers_provided(): void
    {
        $resolver = new CompositeReflectionPropertyResolver();

        $result = $resolver->resolve($this->property, [Attributes::class => $this->attributes]);

        self::assertSame([], $result);
    }

    #[Test]
    public function should_return_empty_when_all_resolvers_return_empty(): void
    {
        $empty = new StubReflectionPropertyResolver();

        $resolver = new CompositeReflectionPropertyResolver($empty, $empty);

        $result = $resolver->resolve($this->property, [Attributes::class => $this->attributes]);

        self::assertSame([], $result);
    }

    #[Test]
    public function should_concatenate_results_from_all_resolvers(): void
    {
        $first = new StubReflectionPropertyResolver(new StringType());
        $second = new StubReflectionPropertyResolver(new IntType());

        $resolver = new CompositeReflectionPropertyResolver($first, $second);

        $result = $resolver->resolve($this->property, [Attributes::class => $this->attributes]);

        self::assertCount(2, $result);
        self::assertInstanceOf(StringType::class, $result[0]);
        self::assertInstanceOf(IntType::class, $result[1]);
    }

    #[Test]
    public function should_concatenate_attributes_alongside_other_validators(): void
    {
        $attributes = $this->attributes;

        $terminal = new StubReflectionPropertyResolver($attributes);
        $other = new StubReflectionPropertyResolver(new StringType());

        $resolver = new CompositeReflectionPropertyResolver($terminal, $other);

        $result = $resolver->resolve($this->property, [Attributes::class => $attributes]);

        self::assertCount(2, $result);
        self::assertSame($attributes, $result[0]);
        self::assertInstanceOf(StringType::class, $result[1]);
    }

    #[Test]
    public function should_collapse_duplicate_attributes_across_resolvers(): void
    {
        $attributes = $this->attributes;

        // Both resolvers emit the same Attributes instance, as happens for a
        // property that cannot hold an object annotated with #[Attributes].
        // The composite must collapse them so the nested Attributes validator
        // runs only once.
        $first = new StubReflectionPropertyResolver($attributes);
        $second = new StubReflectionPropertyResolver($attributes);

        $resolver = new CompositeReflectionPropertyResolver($first, $second);

        $result = $resolver->resolve($this->property, [Attributes::class => $attributes]);

        self::assertSame([$attributes], $result);
    }

    #[Test]
    public function should_stop_consulting_resolvers_once_attributes_is_explicit(): void
    {
        $attributes = $this->attributes;

        $explicit = new StubReflectionPropertyResolver($attributes);
        $other = new StubReflectionPropertyResolver(new IntType());

        $resolver = new CompositeReflectionPropertyResolver($explicit, $other);

        $result = $resolver->resolve($this->classTypedProperty, [Attributes::class => $attributes]);

        self::assertSame([$attributes], $result);
    }

    #[Test]
    public function should_stop_consulting_resolvers_when_attributes_is_wrapped(): void
    {
        $wrapped = new NullOr(new Attributes());

        $explicit = new StubReflectionPropertyResolver($wrapped);
        $other = new StubReflectionPropertyResolver(new IntType());

        $resolver = new CompositeReflectionPropertyResolver($explicit, $other);

        $result = $resolver->resolve($this->classTypedProperty, [Attributes::class => $this->attributes]);

        self::assertSame([$wrapped], $result);
    }
}
