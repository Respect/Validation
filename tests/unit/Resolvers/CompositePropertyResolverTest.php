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
use Respect\Validation\Test\Stubs\WithMixedProperty;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Validators\IntType;
use Respect\Validation\Validators\StringType;

#[Group('rule')]
#[CoversClass(CompositeReflectionPropertyResolver::class)]
final class CompositePropertyResolverTest extends TestCase
{
    private ReflectionProperty $property;

    private Attributes $attributes;

    protected function setUp(): void
    {
        $object = new WithMixedProperty();
        $this->property = new ReflectionProperty($object::class, 'value');
        $this->attributes = new Attributes();
    }

    #[Test]
    public function shouldReturnEmptyWhenNoResolversProvided(): void
    {
        $resolver = new CompositeReflectionPropertyResolver();

        $result = $resolver->resolve($this->property, $this->attributes);

        self::assertSame([], $result);
    }

    #[Test]
    public function shouldReturnEmptyWhenAllResolversReturnEmpty(): void
    {
        $empty = new StubReflectionPropertyResolver();

        $resolver = new CompositeReflectionPropertyResolver($empty, $empty);

        $result = $resolver->resolve($this->property, $this->attributes);

        self::assertSame([], $result);
    }

    #[Test]
    public function shouldConcatenateResultsFromAllResolvers(): void
    {
        $first = new StubReflectionPropertyResolver(new StringType());
        $second = new StubReflectionPropertyResolver(new IntType());

        $resolver = new CompositeReflectionPropertyResolver($first, $second);

        $result = $resolver->resolve($this->property, $this->attributes);

        self::assertCount(2, $result);
        self::assertInstanceOf(StringType::class, $result[0]);
        self::assertInstanceOf(IntType::class, $result[1]);
    }

    #[Test]
    public function shouldConcatenateAttributesAlongsideOtherValidators(): void
    {
        $attributes = $this->attributes;

        $terminal = new StubReflectionPropertyResolver($attributes);
        $other = new StubReflectionPropertyResolver(new StringType());

        $resolver = new CompositeReflectionPropertyResolver($terminal, $other);

        $result = $resolver->resolve($this->property, $attributes);

        self::assertCount(2, $result);
        self::assertSame($attributes, $result[0]);
        self::assertInstanceOf(StringType::class, $result[1]);
    }

    #[Test]
    public function shouldCollapseDuplicateAttributesAcrossResolvers(): void
    {
        $attributes = $this->attributes;

        // Both resolvers emit the same Attributes instance, as happens for a
        // class-typed property annotated with #[Attributes] (DeclaredType and
        // ExplicitAttribute each return [$attributes]). The composite must
        // collapse them so the nested Attributes validator runs only once.
        $first = new StubReflectionPropertyResolver($attributes);
        $second = new StubReflectionPropertyResolver($attributes);

        $resolver = new CompositeReflectionPropertyResolver($first, $second);

        $result = $resolver->resolve($this->property, $attributes);

        self::assertSame([$attributes], $result);
    }
}
