<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Test\Stubs;

use Respect\Validation\Validators\Email;
use Respect\Validation\Validators\Identified;
use Respect\Validation\Validators\IntType;

final class WithIdentifiedAttributes
{
    public function __construct(
        #[Identified('userEmail', new Email())]
        public string $email,
        #[Identified('userAge', new IntType())]
        public int|string $age,
    ) {
    }
}
