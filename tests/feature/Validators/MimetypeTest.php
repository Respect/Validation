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

final class MimetypeTest extends TestCase
{
    #[Test]
    public function should_render_message_when_mimetype_is_invalid(): void
    {
        self::assertSame(
            '"image.png" must have the "image/png" MIME type',
            self::catch(fn() => v::mimetype('image/png')->assert('image.png'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_mimetype_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"tests/fixtures/valid-image.png" must not have the "image/png" MIME type',
            self::catch(fn() => v::not(v::mimetype('image/png'))->assert('tests/fixtures/valid-image.png'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_mimetype_is_invalid(): void
    {
        self::assertSame(
            '- "tests/fixtures/invalid-image.png" must have the "image/png" MIME type',
            self::catch(fn() => v::mimetype('image/png')->assert('tests/fixtures/invalid-image.png'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_mimetype_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "tests/fixtures/valid-image.png" must not have the "image/png" MIME type',
            self::catch(fn() => v::not(v::mimetype('image/png'))->assert('tests/fixtures/valid-image.png'))->getFullMessage(),
        );
    }
}
