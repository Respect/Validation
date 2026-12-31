<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Resolvers;

use ReflectionClass;
use Respect\Validation\Reflection\ReflectionProvider;
use Respect\Validation\Validator;
use Respect\Validation\Validators\Core\Reducer;
use Respect\Validation\Validators\NullOr;
use Respect\Validation\Validators\Property;

final readonly class PropertiesReflectionClassResolver implements ReflectionClassResolver
{
    public function __construct(
        private ReflectionPropertyResolver $propertyResolver,
        private ReflectionProvider $reflectionProvider,
    ) {
    }

    /**
     * @param ReflectionClass<*> $class
     * @param array<class-string<Validator>, Validator> $overwrites
     *
     * @return array<Validator>
     */
    public function resolve(ReflectionClass $class, array $overwrites): array
    {
        $validators = [];
        foreach ($this->reflectionProvider->getInheritedProperties($class->getName()) as $propertyName => $property) {
            $propertyValidators = $this->propertyResolver->resolve($property, $overwrites);
            if ($propertyValidators === []) {
                continue;
            }

            $allowsNull = $property->getType()?->allowsNull() ?? false;

            $childRule = new Reducer(...$propertyValidators);
            $validators[] = new Property(
                $propertyName,
                $allowsNull ? new NullOr($childRule) : $childRule,
                $this->reflectionProvider,
            );
        }

        return $validators;
    }
}
