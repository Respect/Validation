<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Test\Stubs;

use Respect\Validation\Validators\NotBlank;

final class WithNotBlank
{
    public function __construct(
        #[NotBlank]
        public string $username,
        #[NotBlank]
        public string|null $nickname = null,
    ) {
    }
}
