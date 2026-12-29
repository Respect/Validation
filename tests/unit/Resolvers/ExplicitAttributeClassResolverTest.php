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
use Respect\Validation\BypassResolver;
use Respect\Validation\Reflection\ReflectionProvider;
use Respect\Validation\Test\Stubs\WithAttributes;
use Respect\Validation\Test\Stubs\WithMixedProperty;
use Respect\Validation\Test\Stubs\WithNoValidatorAttributes;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Validators\AnyOf;
use Respect\Validation\Validators\Attributes;

#[Group('rule')]
#[CoversClass(ExplicitAttributeReflectionClassResolver::class)]
final class ExplicitAttributeClassResolverTest extends TestCase
{
    #[Test]
    public function should_return_empty_when_class_has_no_validator_attributes(): void
    {
        $resolver = new ExplicitAttributeReflectionClassResolver(new BypassResolver(), new ReflectionProvider());
        $class = new ReflectionClass(WithNoValidatorAttributes::class);

        $result = $resolver->resolve($class, [Attributes::class => new Attributes()]);

        self::assertSame([], $result);
    }

    #[Test]
    public function should_return_validators_from_class_level_attributes(): void
    {
        $resolver = new ExplicitAttributeReflectionClassResolver(new BypassResolver(), new ReflectionProvider());
        $class = new ReflectionClass(WithAttributes::class);

        $result = $resolver->resolve($class, [Attributes::class => new Attributes()]);

        self::assertCount(1, $result);
        self::assertInstanceOf(AnyOf::class, $result[0]);
    }

    #[Test]
    public function should_walk_parent_classes(): void
    {
        $resolver = new ExplicitAttributeReflectionClassResolver(new BypassResolver(), new ReflectionProvider());
        $class = new ReflectionClass(WithMixedProperty::class);

        $result = $resolver->resolve($class, [Attributes::class => new Attributes()]);

        self::assertSame([], $result);
    }
}
