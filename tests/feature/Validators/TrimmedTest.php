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

final class TrimmedTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_with_default_template(): void
    {
        $exception = self::catch(fn() => v::trimmed()->assert(' word'));

        self::assertSame('" word" must not contain leading or trailing whitespace', $exception->getMessage());
        self::assertSame('- " word" must not contain leading or trailing whitespace', $exception->getFullMessage());
        self::assertSame(
            ['trimmed' => '" word" must not contain leading or trailing whitespace'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_with_inverted_template(): void
    {
        $exception = self::catch(fn() => v::not(v::trimmed())->assert('word'));

        self::assertSame('"word" must contain leading or trailing whitespace', $exception->getMessage());
        self::assertSame('- "word" must contain leading or trailing whitespace', $exception->getFullMessage());
        self::assertSame(
            ['notTrimmed' => '"word" must contain leading or trailing whitespace'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_message_with_custom_alternatives(): void
    {
        self::assertSame(
            '"foobaz" must not contain leading or trailing "foo" or "bar"',
            self::catch(fn() => v::trimmed('foo', 'bar')->assert('foobaz'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_with_custom_alternatives_on_negated_rule(): void
    {
        self::assertSame(
            '"bazqux" must contain leading or trailing "foo" or "bar"',
            self::catch(fn() => v::not(v::trimmed('foo', 'bar'))->assert('bazqux'))->getMessage(),
        );
    }
}
