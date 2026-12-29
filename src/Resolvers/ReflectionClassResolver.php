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

interface ReflectionClassResolver
{
    /**
     * @param ReflectionClass<*> $class
     * @param array<class-string<Validator>, Validator> $overwrites
     *
     * @return array<Validator>
     */
    public function resolve(ReflectionClass $class, array $overwrites): array;
}
