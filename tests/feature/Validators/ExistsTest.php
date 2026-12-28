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

final class ExistsTest extends TestCase
{
    #[Test]
    public function should_render_message_when_exists_is_invalid(): void
    {
        self::assertSame(
            '"/path/of/a/non-existent/file" must be an existing file',
            self::catch(fn() => v::exists()->assert('/path/of/a/non-existent/file'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_exists_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"tests/fixtures/valid-image.gif" must not be an existing file',
            self::catch(fn() => v::not(v::exists())->assert('tests/fixtures/valid-image.gif'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_exists_is_invalid(): void
    {
        self::assertSame(
            '- "/path/of/a/non-existent/file" must be an existing file',
            self::catch(fn() => v::exists()->assert('/path/of/a/non-existent/file'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_exists_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "tests/fixtures/valid-image.png" must not be an existing file',
            self::catch(fn() => v::not(v::exists())->assert('tests/fixtures/valid-image.png'))->getFullMessage(),
        );
    }
}
