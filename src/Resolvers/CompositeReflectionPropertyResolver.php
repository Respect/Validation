<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Resolvers;

use ReflectionProperty;
use Respect\Validation\Validator;

use function array_values;
use function in_array;

final class CompositeReflectionPropertyResolver implements ReflectionPropertyResolver
{
    /** @var list<ReflectionPropertyResolver> */
    private readonly array $resolvers;

    public function __construct(ReflectionPropertyResolver ...$resolvers)
    {
        $this->resolvers = array_values($resolvers);
    }

    /**
     * @param array<class-string<Validator>, Validator> $overwrites
     *
     * @return array<Validator>
     */
    public function resolve(ReflectionProperty $property, array $overwrites): array
    {
        $accumulated = [];

        foreach ($this->resolvers as $resolver) {
            $validators = $resolver->resolve($property, $overwrites);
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
