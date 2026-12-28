<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Validators;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class CountryCodeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_country_code_is_invalid(): void
    {
        self::assertSame(
            '"1" must be a country code',
            self::catch(fn() => v::countryCode()->assert('1'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_country_code_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"BR" must not be a country code',
            self::catch(fn() => v::not(v::countryCode())->assert('BR'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_country_code_is_invalid(): void
    {
        self::assertSame(
            '- "1" must be a country code',
            self::catch(fn() => v::countryCode()->assert('1'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_country_code_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "BR" must not be a country code',
            self::catch(fn() => v::not(v::countryCode())->assert('BR'))->getFullMessage(),
        );
    }
}
