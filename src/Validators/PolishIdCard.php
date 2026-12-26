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
use Respect\Validation\Message\Template;
use Respect\Validation\Validators\Core\Simple;

use function is_scalar;
use function ord;
use function preg_match;

/** @see https://en.wikipedia.org/wiki/Polish_identity_card */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
#[Template(
    '{{subject}} must be a Polish Identity Card number',
    '{{subject}} must not be a Polish Identity Card number',
)]
#[Assurance(type: 'scalar')]
final class PolishIdCard extends Simple
{
    private const int ASCII_CODE_0 = 48;
    private const int ASCII_CODE_7 = 55;
    private const int ASCII_CODE_9 = 57;
    private const int ASCII_CODE_A = 65;

    public function isValid(mixed $input): bool
    {
        if (!is_scalar($input)) {
            return false;
        }

        $input = (string) $input;

        if (!preg_match('/\A[A-Z0-9]{9}\z/', $input)) {
            return false;
        }

        $weights = [7, 3, 1, 0, 7, 3, 1, 7, 3];
        $weightedSum = 0;
        for ($i = 0; $i < 9; ++$i) {
            $code = ord($input[$i]);
            if ($i < 3 && $code <= self::ASCII_CODE_9) {
                return false;
            }

            if ($i > 2 && $code >= self::ASCII_CODE_A) {
                return false;
            }

            $difference = $code <= self::ASCII_CODE_9 ? self::ASCII_CODE_0 : self::ASCII_CODE_7;
            $weightedSum += ($code - $difference) * $weights[$i];
        }

        return $weightedSum % 10 == $input[3];
    }
}
