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

final class SlugTest extends TestCase
{
    #[Test]
    public function should_render_message_when_slug_is_invalid(): void
    {
        self::assertSame(
            '"my-Slug" must be a slug',
            self::catch(fn() => v::slug()->assert('my-Slug'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_slug_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"my-slug" must not be a slug',
            self::catch(fn() => v::not(v::slug())->assert('my-slug'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_slug_is_invalid(): void
    {
        self::assertSame(
            '- "my-Slug" must be a slug',
            self::catch(fn() => v::slug()->assert('my-Slug'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_slug_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "my-slug" must not be a slug',
            self::catch(fn() => v::not(v::slug())->assert('my-slug'))->getFullMessage(),
        );
    }
}
