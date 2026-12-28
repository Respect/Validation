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

final class PostalCodeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_postal_code_is_invalid(): void
    {
        self::assertSame(
            '"1057BV" must be a postal code for "BR"',
            self::catch(fn() => v::postalCode('BR')->assert('1057BV'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_postal_code_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"1057BV" must not be a postal code for "NL"',
            self::catch(fn() => v::not(v::postalCode('NL'))->assert('1057BV'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_postal_code_is_invalid(): void
    {
        self::assertSame(
            '- "1057BV" must be a postal code for "BR"',
            self::catch(fn() => v::postalCode('BR')->assert('1057BV'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_postal_code_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "1057BV" must not be a postal code for "NL"',
            self::catch(fn() => v::not(v::postalCode('NL'))->assert('1057BV'))->getFullMessage(),
        );
    }
}
