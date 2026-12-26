<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Julián Gutiérrez <juliangut@gmail.com>
 * SPDX-FileContributor: Senén <senen@instasent.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use Attribute;
use Respect\Fluent\Attributes\Assurance;
use Respect\Validation\Message\Template;
use Respect\Validation\Validators\Core\Simple;

use function array_pop;
use function array_sum;
use function is_numeric;
use function is_string;
use function mb_substr;
use function preg_match;
use function str_contains;
use function str_split;

/** @see https://es.wikipedia.org/wiki/N%C3%BAmero_de_identificaci%C3%B3n_fiscal */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
#[Template(
    '{{subject}} must be a NIF',
    '{{subject}} must not be a NIF',
)]
#[Assurance(type: 'string')]
final class Nif extends Simple
{
    private const string CIF_DIGIT_CONTROL = 'ABEH';

    private const string CIF_LETTER_CONTROL = 'NPQRSW';

    public function isValid(mixed $input): bool
    {
        if (!is_string($input)) {
            return false;
        }

        if (preg_match('/\A(\d{8})([A-Z])\z/', $input, $matches)) {
            return $this->validateDni((int) $matches[1], $matches[2]);
        }

        if (preg_match('/\A([KLMXYZ])(\d{7})([A-Z])\z/', $input, $matches)) {
            return $this->validateNie($matches[1], $matches[2], $matches[3]);
        }

        if (preg_match('/\A([A-HJNP-SUVW])(\d{7})([0-9A-Z])\z/', $input, $matches)) {
            return $this->validateCif($matches[1], $matches[2], $matches[3]);
        }

        return false;
    }

    private function validateDni(int $number, string $control): bool
    {
        return mb_substr('TRWAGMYFPDXBNJZSQVHLCKE', $number % 23, 1) === $control;
    }

    private function validateNie(string $prefix, string $number, string $control): bool
    {
        if ($prefix === 'Y') {
            return $this->validateDni((int) ('1' . $number), $control);
        }

        if ($prefix === 'Z') {
            return $this->validateDni((int) ('2' . $number), $control);
        }

        return $this->validateDni((int) $number, $control);
    }

    private function validateCif(string $prefix, string $number, string $control): bool
    {
        $code = 0;
        $position = 1;
        foreach (str_split($number) as $digit) {
            $digit = (int) $digit;
            $increaser = $digit;
            if ($position % 2 !== 0) {
                $increaser = array_sum(str_split((string) ($digit * 2)));
            }

            $code += $increaser;
            ++$position;
        }

        $digits = str_split((string) $code);
        $lastDigit = (int) array_pop($digits);
        $key = $lastDigit === 0 ? 0 : 10 - $lastDigit;
        $letter = mb_substr('JABCDEFGHI', $key, 1);
        $digitMatches = is_numeric($control) && (int) $key === (int) $control;
        $letterMatches = $letter === $control;

        if (str_contains(self::CIF_DIGIT_CONTROL, $prefix)) {
            return $digitMatches;
        }

        if (str_contains(self::CIF_LETTER_CONTROL, $prefix)) {
            return $letterMatches;
        }

        return $digitMatches || $letterMatches;
    }
}
