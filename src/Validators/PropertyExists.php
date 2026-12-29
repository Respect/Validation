<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use Attribute;
use Respect\Fluent\Attributes\Assurance;
use Respect\Fluent\Attributes\Composable;
use Respect\Validation\Message\Template;
use Respect\Validation\Path;
use Respect\Validation\Reflection\ReflectionProvider;
use Respect\Validation\Result;
use Respect\Validation\Validator;

use function is_object;

#[Composable(without: [All::class, Key::class, Property::class])]
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
#[Template(
    '{{subject}} must be present',
    '{{subject}} must not be present',
)]
#[Assurance(type: 'object')]
final readonly class PropertyExists implements Validator
{
    private ReflectionProvider $reflectionProvider;

    public function __construct(
        private string $propertyName,
        ReflectionProvider|null $reflectionProvider = null,
    ) {
        $this->reflectionProvider = $reflectionProvider ?? new ReflectionProvider();
    }

    public function evaluate(mixed $input): Result
    {
        return Result::of(is_object($input) && $this->hasProperty($input), $input, $this)
            ->withPath(new Path($this->propertyName));
    }

    private function hasProperty(object $object): bool
    {
        return $this->reflectionProvider->getObjectProperty($object, $this->propertyName) !== null;
    }
}
