<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Resolvers;

use ReflectionIntersectionType;
use ReflectionNamedType;
use ReflectionProperty;
use ReflectionType;
use ReflectionUnionType;
use Respect\Validation\Validator;
use Respect\Validation\Validators\Attributes;
use Respect\Validation\Validators\Given;
use Respect\Validation\Validators\ObjectType;

final class DeclaredTypeReflectionPropertyResolver implements ReflectionPropertyResolver
{
    /**
     * @param array<class-string<Validator>, Validator> $overwrites
     *
     * @return array<Validator>
     */
    public function resolve(ReflectionProperty $property, array $overwrites): array
    {
        $type = $property->getType();
        $attributes = $overwrites[Attributes::class] ?? new Attributes();

        if ($type instanceof ReflectionNamedType) {
            return $type->isBuiltin() ? [] : [$attributes];
        }

        if ($type instanceof ReflectionIntersectionType) {
            return [$attributes];
        }

        if (!$type instanceof ReflectionUnionType) {
            return [];
        }

        foreach ($type->getTypes() as $innerType) {
            if (self::mayHoldObject($innerType)) {
                return [new Given(new ObjectType(), $attributes)];
            }
        }

        return [];
    }

    private static function mayHoldObject(ReflectionType $type): bool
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
}
