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

final class FileTest extends TestCase
{
    #[Test]
    public function should_render_message_when_file_is_invalid(): void
    {
        self::assertSame(
            '"tests/fixtures/non-existent.sh" must be an accessible existing file',
            self::catch(fn() => v::file()->assert('tests/fixtures/non-existent.sh'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_file_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"tests/fixtures/valid-image.png" must not be an accessible existing file',
            self::catch(fn() => v::not(v::file())->assert('tests/fixtures/valid-image.png'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_file_is_invalid(): void
    {
        self::assertSame(
            '- "tests/fixtures/non-existent.sh" must be an accessible existing file',
            self::catch(fn() => v::file()->assert('tests/fixtures/non-existent.sh'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_file_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "tests/fixtures/valid-image.png" must not be an accessible existing file',
            self::catch(fn() => v::not(v::file())->assert('tests/fixtures/valid-image.png'))->getFullMessage(),
        );
    }
}
