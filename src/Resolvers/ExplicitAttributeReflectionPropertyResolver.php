<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Resolvers;

use ReflectionAttribute;
use ReflectionProperty;
use Respect\Parameter\Resolver;
use Respect\Validation\Reflection\ReflectionProvider;
use Respect\Validation\Validator;

final readonly class ExplicitAttributeReflectionPropertyResolver implements ReflectionPropertyResolver
{
    public function __construct(
        private Resolver $resolver,
        private ReflectionProvider $reflectionProvider,
    ) {
    }

    /**
     * @param array<class-string<Validator>, Validator> $overwrites
     *
     * @return array<Validator>
     */
    public function resolve(ReflectionProperty $property, array $overwrites): array
    {
        $validators = [];
        foreach ($property->getAttributes(Validator::class, ReflectionAttribute::IS_INSTANCEOF) as $attribute) {
            $propertyValidator = $this->toValidator($attribute, $overwrites);
            $validators[] = $propertyValidator;
        }

        return $validators;
    }

    /**
     * @param ReflectionAttribute<Validator> $attribute
     * @param array<class-string<Validator>, Validator> $overwrites
     */
    private function toValidator(ReflectionAttribute $attribute, array $overwrites): Validator
    {
        /** @var class-string<Validator> $name */
        $name = $attribute->getName();
        if (isset($overwrites[$name])) {
            return $overwrites[$name];
        }

        $reflection = $this->reflectionProvider->getClass($name);
        $constructor = $reflection->getConstructor();
        if ($constructor === null) {
            return $attribute->newInstance();
        }

        return $reflection->newInstanceArgs($this->resolver->resolve($constructor, $attribute->getArguments()));
    }
}
