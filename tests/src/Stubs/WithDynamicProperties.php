<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Test\Stubs;

use AllowDynamicProperties;

/** @property string $dynamic */
#[AllowDynamicProperties]
class WithDynamicProperties
{
    public string $declared = 'value';
}
