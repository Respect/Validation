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

final class LanguageCodeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_language_code_is_invalid(): void
    {
        self::assertSame(
            '`null` must be a language code',
            self::catch(fn() => v::languageCode()->assert(null))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_language_code_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"pt" must not be a language code',
            self::catch(fn() => v::not(v::languageCode())->assert('pt'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_language_code_is_invalid(): void
    {
        self::assertSame(
            '- "por" must be a language code',
            self::catch(fn() => v::languageCode()->assert('por'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_language_code_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "en" must not be a language code',
            self::catch(fn() => v::not(v::languageCode())->assert('en'))->getFullMessage(),
        );
    }
}
