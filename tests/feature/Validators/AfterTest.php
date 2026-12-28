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

final class AfterTest extends TestCase
{
    #[Test]
    public function should_render_message_when_after_is_invalid(): void
    {
        self::assertSame(
            '"two words" must not contain whitespace',
            self::catch(fn() => v::after('trim', v::notSpaced())->assert(' two words '))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_after_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '" something " must not be a string',
            self::catch(fn() => v::not(v::after('stripslashes', v::stringType()))->assert(' some\thing '))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_after_is_invalid(): void
    {
        self::assertSame(
            '- "1234" must be an integer',
            self::catch(fn() => v::after('strval', v::intType())->assert(1234))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_after_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- `true` must not be a boolean',
            self::catch(fn() => v::not(v::after('is_float', v::boolType()))->assert(1.2))->getFullMessage(),
        );
    }
}
