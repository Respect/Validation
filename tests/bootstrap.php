<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

use PHPUnit\Util\ExcludeList;

require __DIR__ . '/../vendor/autoload.php';

// Keeps our own assertion helpers out of failure stack traces, so they point at the test
ExcludeList::addDirectory(__DIR__ . '/src');
