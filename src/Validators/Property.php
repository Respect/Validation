<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alan Taylor <alan@gtrbunny.com>
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Emmerson Siqueira <emmersonsiqueira@gmail.com>
 * SPDX-FileContributor: Fabio Ribeiro <faabiosr@gmail.com>
 * SPDX-FileContributor: Graham Campbell <graham@mineuk.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Nick Lombard <github@jigsoft.co.za>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use Attribute;
use Respect\Fluent\Attributes\Assurance;
use Respect\Fluent\Attributes\AssuranceSubject;
use Respect\Fluent\Attributes\AssuranceSubjectMode;
use Respect\Fluent\Attributes\Composable;
use Respect\Fluent\Attributes\ComposableParameter;
use Respect\Validation\Path;
use Respect\Validation\Reflection\ReflectionProvider;
use Respect\Validation\Result;
use Respect\Validation\Validator;

#[Composable(prefix: self::class, without: [All::class, Key::class, self::class])]
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
#[Assurance(type: 'object')]
#[AssuranceSubject(AssuranceSubjectMode::Container)]
final readonly class Property implements Validator
{
    private ReflectionProvider $reflectionProvider;

    public function __construct(
        #[ComposableParameter]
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
            return $propertyExistsResult->withNameFrom($this->validator);
        }

        return $this->validator
            ->evaluate($this->getPropertyValue($input, $this->propertyName))
            ->withPath($propertyExistsResult->path ?? new Path($this->propertyName));
    }

    private function getPropertyValue(object $object, string $propertyName): mixed
    {
        $property = $this->reflectionProvider->getObjectProperty($object, $propertyName);
        if ($property === null) {
            return null;
        }

        return $property->isInitialized($object) ? $property->getValue($object) : null;
    }
}
