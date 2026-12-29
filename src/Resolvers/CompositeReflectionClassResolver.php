<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Resolvers;

use ReflectionClass;
use Respect\Validation\Validator;

use function array_values;
use function in_array;

final class CompositeReflectionClassResolver implements ReflectionClassResolver
{
    /** @var list<ReflectionClassResolver> */
    private readonly array $resolvers;

    public function __construct(ReflectionClassResolver ...$resolvers)
    {
        $this->resolvers = array_values($resolvers);
    }

    /**
     * @param ReflectionClass<*> $class
     * @param array<class-string<Validator>, Validator> $overwrites
     *
     * @return array<Validator>
     */
    public function resolve(ReflectionClass $class, array $overwrites): array
    {
        $accumulated = [];

        foreach ($this->resolvers as $resolver) {
            $validators = $resolver->resolve($class, $overwrites);
            if ($validators === []) {
                continue;
            }

            foreach ($validators as $validator) {
                if (in_array($validator, $overwrites, true) && in_array($validator, $accumulated, true)) {
                    continue;
                }

                $accumulated[] = $validator;
            }
        }

        return $accumulated;
    }
}
