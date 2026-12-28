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

final class PolishIdCardTest extends TestCase
{
    #[Test]
    public function should_render_message_when_polish_id_card_is_invalid(): void
    {
        self::assertSame(
            '"AYE205411" must be a Polish Identity Card number',
            self::catch(fn() => v::polishIdCard()->assert('AYE205411'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_polish_id_card_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"AYE205410" must not be a Polish Identity Card number',
            self::catch(fn() => v::not(v::polishIdCard())->assert('AYE205410'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_polish_id_card_is_invalid(): void
    {
        self::assertSame(
            '- "AYE205411" must be a Polish Identity Card number',
            self::catch(fn() => v::polishIdCard()->assert('AYE205411'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_polish_id_card_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "AYE205410" must not be a Polish Identity Card number',
            self::catch(fn() => v::not(v::polishIdCard())->assert('AYE205410'))->getFullMessage(),
        );
    }
}
