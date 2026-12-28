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

final class HexRgbColorTest extends TestCase
{
    #[Test]
    public function should_render_message_when_hex_rgb_color_is_invalid(): void
    {
        self::assertSame(
            '"invalid" must be a hex RGB color',
            self::catch(fn() => v::hexRgbColor()->assert('invalid'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_hex_rgb_color_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"#808080" must not be a hex RGB color',
            self::catch(fn() => v::not(v::hexRgbColor())->assert('#808080'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_hex_rgb_color_is_invalid(): void
    {
        self::assertSame(
            '- "invalid" must be a hex RGB color',
            self::catch(fn() => v::hexRgbColor()->assert('invalid'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_hex_rgb_color_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "#808080" must not be a hex RGB color',
            self::catch(fn() => v::not(v::hexRgbColor())->assert('#808080'))->getFullMessage(),
        );
    }
}
