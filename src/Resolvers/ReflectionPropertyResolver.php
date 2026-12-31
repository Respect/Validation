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

interface ReflectionPropertyResolver
{
    /**
     * @param array<class-string<Validator>, Validator> $overwrites
     *
     * @return array<Validator>
     */
    public function resolve(ReflectionProperty $property, array $overwrites): array;
}
