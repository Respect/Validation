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
use Respect\Validation\Validators\Core\Wrapper;

#[Composable(without: [Not::class])]
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
final readonly class NotBlank extends Wrapper
{
    public function __construct()
    {
        parent::__construct(new Not(new Blank()));
    }
}
