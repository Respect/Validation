<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Aleksandr Gorshkov <mazanax@yandex.ru>
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Andy Snell <andysnell@gmail.com>
 * SPDX-FileContributor: Fabio Ribeiro <faabiosr@gmail.com>
 * SPDX-FileContributor: Graham Campbell <graham@mineuk.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Jean Pimentel <jeanfap@gmail.com>
 * SPDX-FileContributor: Nick Lombard <github@jigsoft.co.za>
 * SPDX-FileContributor: Rakshit <rakshit087@gmail.com>
 * SPDX-FileContributor: William Espindola <oi@williamespindola.com.br>
 */

declare(strict_types=1);

namespace Respect\Validation\Validators;

use Attribute;
use Respect\Fluent\Attributes\Assurance;
use Respect\Validation\Exceptions\InvalidValidatorException;
use Respect\Validation\Message\Template;
use Respect\Validation\Result;
use Respect\Validation\Validator;

use function array_keys;
use function is_scalar;
use function preg_match;
use function preg_replace;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
#[Template(
    '{{subject}} must be a credit card number',
    '{{subject}} must not be a credit card number',
    self::TEMPLATE_STANDARD,
)]
#[Template(
    '{{subject}} must be a {{brand|raw}} credit card number',
    '{{subject}} must not be a {{brand|raw}} credit card number',
    self::TEMPLATE_BRANDED,
)]
#[Assurance(type: 'scalar')]
final readonly class CreditCard implements Validator
{
    public const string TEMPLATE_BRANDED = '__branded__';
    public const string ANY = 'Any';
    public const string AMERICAN_EXPRESS = 'American Express';
    public const string DINERS_CLUB = 'Diners Club';
    public const string DISCOVER = 'Discover';
    public const string JCB = 'JCB';
    public const string MASTERCARD = 'MasterCard';
    public const string VISA = 'Visa';
    public const string RUPAY = 'RuPay';

    private const array BRAND_REGEX_LIST = [
        self::ANY => '/\A[0-9]+\z/',
        self::AMERICAN_EXPRESS => '/\A3[47]\d{13}\z/',
        self::DINERS_CLUB => '/\A3(?:0[0-5]|[68]\d)\d{11}\z/',
        self::DISCOVER => '/\A6(?:011|5\d{2})\d{12}\z/',
        self::JCB => '/\A(?:(?:2131|1800)\d{11}|35(?:2[89]|[3-8]\d)\d{12})\z/',
        self::MASTERCARD => '/\A(?:5[1-5]\d{2}|222[1-9]|22[3-9]\d|2[3-6]\d{2}|27[01]\d|2720)\d{12}\z/',
        self::VISA => '/\A4\d{12}(?:\d{3})?\z/',
        self::RUPAY => '/\A6(?!011)(?:0[0-9]{14}|52[12][0-9]{12})\z/',
    ];

    public function __construct(
        private string $brand = self::ANY,
    ) {
        if (!isset(self::BRAND_REGEX_LIST[$brand])) {
            throw new InvalidValidatorException(
                '"%s" is not a valid credit card brand (Available: %s)',
                $brand,
                array_keys(self::BRAND_REGEX_LIST),
            );
        }
    }

    public function evaluate(mixed $input): Result
    {
        $parameters = ['brand' => $this->brand];
        $template = $this->brand === self::ANY ? self::TEMPLATE_STANDARD : self::TEMPLATE_BRANDED;
        if (!is_scalar($input)) {
            return Result::failed($input, $this, $parameters, $template);
        }

        $filteredInput = (string) preg_replace('/[ .-]/', '', (string) $input);
        if (!(new Luhn())->evaluate($filteredInput)->hasPassed) {
            return Result::failed($input, $this, $parameters, $template);
        }

        return Result::of(
            preg_match(self::BRAND_REGEX_LIST[$this->brand], $filteredInput) > 0,
            $input,
            $this,
            $parameters,
            $template,
        );
    }
}
