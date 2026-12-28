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

use function chr;

final class PrintableTest extends TestCase
{
    #[Test]
    public function should_render_message_when_printable_is_invalid(): void
    {
        self::assertSame(
            '"" must consist only of printable characters',
            self::catch(fn() => v::printable()->assert(''))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_printable_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"abc" must not consist only of printable characters',
            self::catch(fn() => v::not(v::printable())->assert('abc'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_printable_is_invalid(): void
    {
        self::assertSame(
            '- "foo\\nbar" must consist only of printable characters',
            self::catch(fn() => v::printable()->assert('foo' . chr(10) . 'bar'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_printable_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "$%asd" must not consist only of printable characters',
            self::catch(fn() => v::not(v::printable())->assert('$%asd'))->getFullMessage(),
        );
    }
}
