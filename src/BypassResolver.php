<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 */

declare(strict_types=1);

namespace Respect\Validation;

use ReflectionFunctionAbstract;
use Respect\Parameter\Resolver;

final class BypassResolver implements Resolver
{
    /**
     * @param array<mixed> $arguments
     *
     * @return array<mixed>
     */
    public function resolve(ReflectionFunctionAbstract $reflection, array $arguments): array
    {
        return $arguments;
    }
}
