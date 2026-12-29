<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Test\Stubs;

use ReflectionClass;
use Respect\Validation\Resolvers\ReflectionClassResolver;
use Respect\Validation\Validator;


use function array_values;


final class StubReflectionClassResolver implements ReflectionClassResolver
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
    public function resolve(ReflectionClass $class, array $overwrites): array
    {
        return $this->validators;
    }
}
