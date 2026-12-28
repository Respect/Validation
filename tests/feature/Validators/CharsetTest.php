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

final class CharsetTest extends TestCase
{
    #[Test]
    public function should_render_message_when_charset_is_invalid(): void
    {
        self::assertSame(
            '"açaí" must consist only of characters from the "ASCII" character-set',
            self::catch(fn() => v::charset('ASCII')->assert('açaí'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_charset_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"açaí" must not consist only of characters from the "UTF-8" character-set',
            self::catch(fn() => v::not(v::charset('UTF-8'))->assert('açaí'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_charset_is_invalid(): void
    {
        self::assertSame(
            '- "açaí" must consist only of characters from the "ASCII" character-set',
            self::catch(fn() => v::charset('ASCII')->assert('açaí'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_charset_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "açaí" must not consist only of characters from the "UTF-8" character-set',
            self::catch(fn() => v::not(v::charset('UTF-8'))->assert('açaí'))->getFullMessage(),
        );
    }
}
