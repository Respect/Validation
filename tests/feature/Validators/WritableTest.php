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

final class WritableTest extends TestCase
{
    #[Test]
    public function should_render_message_when_writable_is_invalid(): void
    {
        self::assertSame(
            '"/path/of/a/valid/writable/file.txt" must be an accessible existing writable filesystem entry',
            self::catch(fn() => v::writable()->assert('/path/of/a/valid/writable/file.txt'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_writable_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"tests/fixtures/valid-image.png" must not be an accessible existing writable filesystem entry',
            self::catch(fn() => v::not(v::writable())->assert('tests/fixtures/valid-image.png'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_writable_is_invalid(): void
    {
        self::assertSame(
            '- `[]` must be an accessible existing writable filesystem entry',
            self::catch(fn() => v::writable()->assert([]))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_writable_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "tests/fixtures/invalid-image.png" must not be an accessible existing writable filesystem entry',
            self::catch(fn() => v::not(v::writable())->assert('tests/fixtures/invalid-image.png'))->getFullMessage(),
        );
    }
}
