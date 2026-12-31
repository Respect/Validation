<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Resolvers;

use ReflectionClass;
use ReflectionIntersectionType;
use ReflectionNamedType;
use ReflectionObject;
use ReflectionProperty;
use ReflectionReference;
use ReflectionType;
use ReflectionUnionType;
use Respect\Validation\Validator;

use function array_keys;
use function array_values;
use function in_array;
use function is_array;
use function spl_object_id;

final class CompositeReflectionPropertyResolver implements ReflectionPropertyResolver
{
    /** @var list<ReflectionPropertyResolver> */
    private readonly array $resolvers;

    public function __construct(ReflectionPropertyResolver ...$resolvers)
    {
        $this->resolvers = array_values($resolvers);
    }

    /**
     * Iterates the child resolvers in order and concatenates their results.
     *
     * Once the accumulated validators hold an instance of one of the
     * overwrite classes — for `Attributes`, any `Attributes` validator,
     * including one wrapped inside another rule such as
     * `#[NullOr(new Attributes())]` — later resolvers are skipped, so the
     * implicit recursion they would add is suppressed in favor of the
     * explicit one.
     *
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

            if (
                $overwrites !== []
                && self::mayHoldObject($property->getType())
                && self::containsOverwrite($accumulated, array_keys($overwrites))
            ) {
                break;
            }
        }

        return $accumulated;
    }

    private static function mayHoldObject(ReflectionType|null $type): bool
    {
        if ($type instanceof ReflectionNamedType) {
            return !$type->isBuiltin();
        }

        if ($type instanceof ReflectionIntersectionType) {
            return true;
        }

        if (!$type instanceof ReflectionUnionType) {
            return false;
        }

        foreach ($type->getTypes() as $innerType) {
            if (self::mayHoldObject($innerType)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Detects an instance of one of the classes anywhere inside the
     * validators, including wrapped in other rules or nested in validator
     * arrays.
     *
     * @param array<Validator> $validators
     * @param list<class-string<Validator>> $classes
     * @param array<string, true> $visited
     */
    private static function containsOverwrite(array $validators, array $classes, array &$visited = []): bool
    {
        foreach ($validators as $validator) {
            if (self::containsClass($validator, $classes, $visited)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param list<class-string<Validator>> $classes
     * @param array<string, true> $visited
     */
    private static function containsClass(mixed $value, array $classes, array &$visited = []): bool
    {
        foreach ($classes as $class) {
            if ($value instanceof $class) {
                return true;
            }
        }

        if (is_array($value)) {
            foreach ($value as $key => $item) {
                if (is_array($item) && !self::isUnvisitedReference($value, $key, $visited)) {
                    continue;
                }

                if (self::containsClass($item, $classes, $visited)) {
                    return true;
                }
            }

            return false;
        }

        if (!$value instanceof Validator) {
            return false;
        }

        $objectId = 'validator:' . spl_object_id($value);
        if (isset($visited[$objectId])) {
            return false;
        }

        $visited[$objectId] = true;
        $reflection = new ReflectionObject($value);
        while ($reflection instanceof ReflectionClass) {
            foreach ($reflection->getProperties() as $property) {
                if (!$property->isInitialized($value)) {
                    continue;
                }

                if (self::containsClass($property->getValue($value), $classes, $visited)) {
                    return true;
                }
            }

            $reflection = $reflection->getParentClass();
        }

        return false;
    }

    /**
     * @param array<mixed> $array
     * @param array<string, true> $visited
     */
    private static function isUnvisitedReference(array $array, int|string $key, array &$visited): bool
    {
        $reference = ReflectionReference::fromArrayElement($array, $key);
        if ($reference === null) {
            return true;
        }

        $referenceId = 'reference:' . $reference->getId();
        if (isset($visited[$referenceId])) {
            return false;
        }

        $visited[$referenceId] = true;

        return true;
    }
}
