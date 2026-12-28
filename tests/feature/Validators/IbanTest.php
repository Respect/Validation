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

final class IbanTest extends TestCase
{
    #[Test]
    public function should_render_message_when_iban_is_invalid(): void
    {
        self::assertSame(
            '"SE35 5000 5880 7742" must be an IBAN',
            self::catch(fn() => v::iban()->assert('SE35 5000 5880 7742'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_iban_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"GB82 WEST 1234 5698 7654 32" must not be an IBAN',
            self::catch(fn() => v::not(v::iban())->assert('GB82 WEST 1234 5698 7654 32'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_iban_is_invalid(): void
    {
        self::assertSame(
            '- "NOT AN IBAN" must be an IBAN',
            self::catch(fn() => v::iban()->assert('NOT AN IBAN'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_iban_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "HU93 1160 0006 0000 0000 1234 5676" must not be an IBAN',
            self::catch(fn() => v::not(v::iban())->assert('HU93 1160 0006 0000 0000 1234 5676'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_iban_is_valid_on_negated_rule_with_another_country_code(): void
    {
        self::assertSame(
            '"BJ66 BJ18 5011 0000 1400 0247 0305" must not be an IBAN',
            self::catch(fn() => v::not(v::iban())->assert('BJ66 BJ18 5011 0000 1400 0247 0305'))->getMessage(),
        );
    }
}
