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

final class UrlTest extends TestCase
{
    #[Test]
    public function should_render_message_when_url_is_invalid(): void
    {
        self::assertSame(
            '"example.com" must be a URL',
            self::catch(fn() => v::url()->assert('example.com'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_url_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"http://example.com" must not be a URL',
            self::catch(fn() => v::not(v::url())->assert('http://example.com'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_url_is_invalid(): void
    {
        self::assertSame(
            '- "example.com" must be a URL',
            self::catch(fn() => v::url()->assert('example.com'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_url_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "http://example.com" must not be a URL',
            self::catch(fn() => v::not(v::url())->assert('http://example.com'))->getFullMessage(),
        );
    }
}
