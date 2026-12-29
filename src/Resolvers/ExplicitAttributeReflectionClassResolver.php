<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Resolvers;

use ReflectionAttribute;
use ReflectionClass;
use Respect\Parameter\Resolver;
use Respect\Validation\Reflection\ReflectionProvider;
use Respect\Validation\Validator;

final readonly class ExplicitAttributeReflectionClassResolver implements ReflectionClassResolver
{
    public function __construct(
        private Resolver $resolver,
        private ReflectionProvider $reflectionProvider,
    ) {
    }

    /**
     * @param ReflectionClass<*> $class
     * @param array<class-string, object> $overwrites
     *
     * @return array<Validator>
     */
    public function resolve(ReflectionClass $class, array $overwrites): array
    {
        $validators = [];
        while ($class instanceof ReflectionClass) {
            foreach ($class->getAttributes(Validator::class, ReflectionAttribute::IS_INSTANCEOF) as $attribute) {
                $validators[] = $this->instantiateAttribute($attribute);
            }

            $class = $class->getParentClass();
        }

        return $validators;
    }

    /** @param ReflectionAttribute<Validator> $attribute */
    private function instantiateAttribute(ReflectionAttribute $attribute): Validator
    {
        $reflection = $this->reflectionProvider->getClass($attribute->getName());
        $constructor = $reflection->getConstructor();
        if ($constructor === null) {
            return $attribute->newInstance();
        }

        return $reflection->newInstanceArgs($this->resolver->resolve($constructor, $attribute->getArguments()));
    }
}
