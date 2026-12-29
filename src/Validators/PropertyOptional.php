<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Fabio Ribeiro <faabiosr@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use Attribute;
use Respect\Fluent\Attributes\Composable;
use Respect\Validation\Reflection\ReflectionProvider;
use Respect\Validation\Result;
use Respect\Validation\Validator;

#[Composable(without: [All::class, Key::class, Property::class])]
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
final readonly class PropertyOptional implements Validator
{
    private ReflectionProvider $reflectionProvider;

    public function __construct(
        private string $propertyName,
        private Validator $validator,
        ReflectionProvider|null $reflectionProvider = null,
    ) {
        $this->reflectionProvider = $reflectionProvider ?? new ReflectionProvider();
    }

    public function evaluate(mixed $input): Result
    {
        $propertyExistsResult = (new PropertyExists($this->propertyName, $this->reflectionProvider))->evaluate($input);
        if (!$propertyExistsResult->hasPassed) {
            return $propertyExistsResult->withNameFrom($this->validator)->withToggledModeAndValidation();
        }

        return (new Property($this->propertyName, $this->validator, $this->reflectionProvider))->evaluate($input);
    }
}
