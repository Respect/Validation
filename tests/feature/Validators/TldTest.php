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

final class TldTest extends TestCase
{
    #[Test]
    public function should_render_message_when_tld_is_invalid(): void
    {
        self::assertSame(
            '"42" must be a top-level domain name',
            self::catch(fn() => v::tld()->assert('42'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_tld_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"com" must not be a top-level domain name',
            self::catch(fn() => v::not(v::tld())->assert('com'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_tld_is_invalid(): void
    {
        self::assertSame(
            '- "1984" must be a top-level domain name',
            self::catch(fn() => v::tld()->assert('1984'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_tld_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "com" must not be a top-level domain name',
            self::catch(fn() => v::not(v::tld())->assert('com'))->getFullMessage(),
        );
    }
}
