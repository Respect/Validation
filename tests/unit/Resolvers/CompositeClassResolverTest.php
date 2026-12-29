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
use Respect\Validation\Test\Stubs\StubReflectionClassResolver;
use Respect\Validation\Test\Stubs\WithMixedProperty;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Validators\Attributes;
use Respect\Validation\Validators\IntType;
use Respect\Validation\Validators\StringType;

#[Group('rule')]
#[CoversClass(CompositeReflectionClassResolver::class)]
final class CompositeClassResolverTest extends TestCase
{
    /** @var ReflectionClass<*> */
    private ReflectionClass $class;

    private Attributes $attributes;

    protected function setUp(): void
    {
        $this->class = new ReflectionClass(WithMixedProperty::class);
        $this->attributes = new Attributes();
    }

    #[Test]
    public function should_return_empty_when_no_resolvers_provided(): void
    {
        $resolver = new CompositeReflectionClassResolver();

        $result = $resolver->resolve($this->class, [Attributes::class => $this->attributes]);

        self::assertSame([], $result);
    }

    #[Test]
    public function should_return_empty_when_all_resolvers_return_empty(): void
    {
        $empty = new StubReflectionClassResolver();

        $resolver = new CompositeReflectionClassResolver($empty, $empty);

        $result = $resolver->resolve($this->class, [Attributes::class => $this->attributes]);

        self::assertSame([], $result);
    }

    #[Test]
    public function should_concatenate_results_from_all_resolvers(): void
    {
        $first = new StubReflectionClassResolver(new StringType());
        $second = new StubReflectionClassResolver(new IntType());

        $resolver = new CompositeReflectionClassResolver($first, $second);

        $result = $resolver->resolve($this->class, [Attributes::class => $this->attributes]);

        self::assertCount(2, $result);
        self::assertInstanceOf(StringType::class, $result[0]);
        self::assertInstanceOf(IntType::class, $result[1]);
    }

    #[Test]
    public function should_concatenate_attributes_alongside_other_validators(): void
    {
        $attributes = $this->attributes;

        $terminal = new StubReflectionClassResolver($attributes);
        $other = new StubReflectionClassResolver(new StringType());

        $resolver = new CompositeReflectionClassResolver($terminal, $other);

        $result = $resolver->resolve($this->class, [Attributes::class => $attributes]);

        self::assertCount(2, $result);
        self::assertSame($attributes, $result[0]);
        self::assertInstanceOf(StringType::class, $result[1]);
    }

    #[Test]
    public function should_collapse_duplicate_attributes_across_resolvers(): void
    {
        $attributes = $this->attributes;

        $first = new StubReflectionClassResolver($attributes);
        $second = new StubReflectionClassResolver($attributes);

        $resolver = new CompositeReflectionClassResolver($first, $second);

        $result = $resolver->resolve($this->class, [Attributes::class => $attributes]);

        self::assertSame([$attributes], $result);
    }
}
