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

final class IsbnTest extends TestCase
{
    #[Test]
    public function should_render_message_when_isbn_is_invalid(): void
    {
        self::assertSame(
            '"ISBN-12: 978-0-596-52068-7" must be an ISBN',
            self::catch(fn() => v::isbn()->assert('ISBN-12: 978-0-596-52068-7'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_isbn_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"ISBN-13: 978-0-596-52068-7" must not be an ISBN',
            self::catch(fn() => v::not(v::isbn())->assert('ISBN-13: 978-0-596-52068-7'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_isbn_is_invalid(): void
    {
        self::assertSame(
            '- "978 10 596 52068 7" must be an ISBN',
            self::catch(fn() => v::isbn()->assert('978 10 596 52068 7'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_isbn_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "978 0 596 52068 7" must not be an ISBN',
            self::catch(fn() => v::not(v::isbn())->assert('978 0 596 52068 7'))->getFullMessage(),
        );
    }
}
