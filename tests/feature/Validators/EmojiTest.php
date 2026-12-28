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

final class EmojiTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_emoji_is_invalid(): void
    {
        $exception = self::catch(fn() => v::emoji()->assert('☎︎'));

        self::assertSame(
            '"☎︎" must be an emoji',
            $exception->getMessage(),
        );
        self::assertSame(
            '- "☎︎" must be an emoji',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['emoji' => '"☎︎" must be an emoji'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_emoji_is_valid_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::emoji())->assert('🐼'));

        self::assertSame(
            '"🐼" must not be an emoji',
            $exception->getMessage(),
        );
        self::assertSame(
            '- "🐼" must not be an emoji',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notEmoji' => '"🐼" must not be an emoji'],
            $exception->getMessages(),
        );
    }
}
