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

final class ExtensionTest extends TestCase
{
    #[Test]
    public function should_render_message_when_extension_is_invalid(): void
    {
        self::assertSame(
            '"filename.txt" must have the "png" extension',
            self::catch(fn() => v::extension('png')->assert('filename.txt'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_extension_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"filename.gif" must not have the "gif" extension',
            self::catch(fn() => v::not(v::extension('gif'))->assert('filename.gif'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_extension_is_invalid(): void
    {
        self::assertSame(
            '- "filename.wav" must have the "mp3" extension',
            self::catch(fn() => v::extension('mp3')->assert('filename.wav'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_extension_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "tests/fixtures/invalid-image.png" must not have the "png" extension',
            self::catch(fn() => v::not(v::extension('png'))->assert('tests/fixtures/invalid-image.png'))->getFullMessage(),
        );
    }
}
