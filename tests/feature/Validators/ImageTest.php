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
use stdClass;

final class ImageTest extends TestCase
{
    #[Test]
    public function should_render_message_when_image_is_invalid(): void
    {
        self::assertSame(
            '"tests/fixtures/invalid-image.png" must be an accessible existing image file',
            self::catch(fn() => v::image()->assert('tests/fixtures/invalid-image.png'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_image_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"tests/fixtures/valid-image.png" must not be an accessible existing image file',
            self::catch(fn() => v::not(v::image())->assert('tests/fixtures/valid-image.png'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_image_is_invalid(): void
    {
        self::assertSame(
            '- `stdClass {}` must be an accessible existing image file',
            self::catch(fn() => v::image()->assert(new stdClass()))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_image_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "tests/fixtures/valid-image.gif" must not be an accessible existing image file',
            self::catch(fn() => v::not(v::image())->assert('tests/fixtures/valid-image.gif'))->getFullMessage(),
        );
    }
}
