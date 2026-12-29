<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use Attribute;
use Respect\Fluent\Attributes\Composable;
use Respect\Validation\Id;
use Respect\Validation\Result;
use Respect\Validation\Validator;

use function is_string;

#[Composable(without: [All::class, Key::class, Property::class, Not::class, NullOr::class, UndefOr::class])]
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
final readonly class Identified implements Validator
{
    private Id $id;

    public function __construct(
        string|Id $id,
        private Validator $validator,
    ) {
        $this->id = is_string($id) ? new Id($id) : $id;
    }

    public function evaluate(mixed $input): Result
    {
        return $this->validator->evaluate($input)->withId($this->id);
    }
}
