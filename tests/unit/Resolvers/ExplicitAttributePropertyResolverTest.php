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
use Respect\Validation\BypassResolver;
use Respect\Validation\Reflection\ReflectionProvider;
use Respect\Validation\Test\Stubs\WithExplicitAttributesAttributeProperty;
use Respect\Validation\Test\Stubs\WithExplicitStringTypeProperty;
use Respect\Validation\Test\Stubs\WithNoValidatorAttributes;
use Respect\Validation\Test\TestCase;
use Respect\Validation\Validators\Attributes;
use Respect\Validation\Validators\StringType;

use function in_array;

#[Group('rule')]
#[CoversClass(ExplicitAttributeReflectionPropertyResolver::class)]
final class ExplicitAttributePropertyResolverTest extends TestCase
{
    private ExplicitAttributeReflectionPropertyResolver $resolver;

    protected function setUp(): void
    {
        $this->resolver = new ExplicitAttributeReflectionPropertyResolver(new BypassResolver(), new ReflectionProvider());
    }

    #[Test]
    public function should_return_empty_when_property_has_no_validator_attributes(): void
    {
        $property = new ReflectionProperty(WithNoValidatorAttributes::class, 'value');
        $attributes = new Attributes();

        $result = $this->resolver->resolve($property, [Attributes::class => $attributes]);

        self::assertSame([], $result);
    }

    #[Test]
    public function should_return_validator_when_property_has_single_validator_attribute(): void
    {
        $property = new ReflectionProperty(WithExplicitStringTypeProperty::class, 'name');
        $attributes = new Attributes();

        $result = $this->resolver->resolve($property, [Attributes::class => $attributes]);

        self::assertCount(1, $result);
        self::assertInstanceOf(StringType::class, $result[0]);
        self::assertFalse(in_array($attributes, $result, true));
    }

    #[Test]
    public function should_return_attributes_when_property_has_attributes_attribute(): void
    {
        $property = new ReflectionProperty(WithExplicitAttributesAttributeProperty::class, 'address');
        $attributes = new Attributes();

        $result = $this->resolver->resolve($property, [Attributes::class => $attributes]);

        self::assertCount(1, $result);
        self::assertSame($attributes, $result[0]);
        self::assertTrue(in_array($attributes, $result, true));
    }
}
