<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Test\Stubs;

use ReflectionProperty;
use Respect\Validation\Resolvers\ReflectionPropertyResolver;
use Respect\Validation\Validator;

use function array_values;

final class StubReflectionPropertyResolver implements ReflectionPropertyResolver
{
    /** @var list<Validator> */
    private readonly array $validators;

    public function __construct(Validator ...$validators)
    {
        $this->validators = array_values($validators);
    }

    /**
     * @param array<class-string<Validator>, Validator> $overwrites
     *
     * @return array<Validator>
     */
    public function resolve(ReflectionProperty $property, array $overwrites): array
    {
        return $this->validators;
    }
}
