<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Mazen Touati <mazen_touati@hotmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use Attribute;
use Respect\Fluent\Attributes\Assurance;
use Respect\Validation\Helpers\DataLoader;
use Respect\Validation\Message\Template;
use Respect\Validation\Validators\Core\Simple;

use function bcmod;
use function is_string;
use function ord;
use function preg_match;
use function preg_replace_callback;
use function str_replace;
use function strlen;
use function strval;
use function substr;

/** @see https://github.com/mdomke/schwifty */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
#[Template(
    '{{subject}} must be an IBAN',
    '{{subject}} must not be an IBAN',
)]
#[Assurance(type: 'string')]
final class Iban extends Simple
{
    /**
     * Countries whose banks use IBAN format account numbers without a format
     * registered in the ISO 13616 registry. Their lengths are curated through
     * pull requests, with published account details as sources.
     *
     * A country must be removed from this list as soon as its format is
     * registered, since the lengths here take precedence over the registry.
     */
    private const array COUNTRIES_LENGTHS_EXTRA = [
        'BJ' => 28,
        'BF' => 28,
        'CM' => 27,
        'CF' => 27,
        'TD' => 27,
        'KM' => 27,
        'CG' => 27,
        'CI' => 28,
        'GQ' => 27,
        'GA' => 27,
        'ML' => 28,
        'NE' => 28,
        'SN' => 28,
        'TG' => 28,
    ];

    public function isValid(mixed $input): bool
    {
        if (!is_string($input)) {
            return false;
        }

        $iban = str_replace(' ', '', $input);
        if (!preg_match('/[A-Z0-9]{15,34}/', $iban)) {
            return false;
        }

        $countryCode = substr($iban, 0, 2);
        if (!$this->hasValidCountryLength($iban, $countryCode)) {
            return false;
        }

        $checkDigits = substr($iban, 2, 2);
        $bban = substr($iban, 4);
        $rearranged = $bban . $countryCode . $checkDigits;

        return bcmod($this->convertToIntegerAsString($rearranged), '97') === '1';
    }

    private function hasValidCountryLength(string $iban, string $countryCode): bool
    {
        $countriesLengths = self::COUNTRIES_LENGTHS_EXTRA + DataLoader::load('iban-country.php');

        if (!isset($countriesLengths[$countryCode])) {
            return false;
        }

        return strlen($iban) === $countriesLengths[$countryCode];
    }

    private function convertToIntegerAsString(string $reArrangedIban): string
    {
        return (string) preg_replace_callback(
            '/[A-Z]/',
            static function (array $match): string {
                return strval(ord($match[0]) - 55);
            },
            $reArrangedIban,
        );
    }
}
