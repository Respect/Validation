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
use Respect\Validation\Test\Stubs\WithAttributes;
use Respect\Validation\Test\Stubs\WithMixedProperty;
use Respect\Validation\Test\Stubs\WithNoValidatorAttributes;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Validators\AnyOf;

#[Group('rule')]
#[CoversClass(ExplicitAttributeReflectionClassResolver::class)]
final class ExplicitAttributeClassResolverTest extends TestCase
{
    #[Test]
    public function shouldReturnEmptyWhenClassHasNoValidatorAttributes(): void
    {
        $resolver = new ExplicitAttributeReflectionClassResolver();
        $class = new ReflectionClass(WithNoValidatorAttributes::class);

        $result = $resolver->resolve($class, new Attributes());

        self::assertSame([], $result);
    }

    #[Test]
    public function shouldReturnValidatorsFromClassLevelAttributes(): void
    {
        $resolver = new ExplicitAttributeReflectionClassResolver();
        $class = new ReflectionClass(WithAttributes::class);

        $result = $resolver->resolve($class, new Attributes());

        self::assertCount(1, $result);
        self::assertInstanceOf(AnyOf::class, $result[0]);
    }

    #[Test]
    public function shouldWalkParentClasses(): void
    {
        $resolver = new ExplicitAttributeReflectionClassResolver();
        $class = new ReflectionClass(WithMixedProperty::class);

        $result = $resolver->resolve($class, new Attributes());

        self::assertSame([], $result);
    }
}
