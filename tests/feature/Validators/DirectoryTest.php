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

use function dirname;

final class DirectoryTest extends TestCase
{
    #[Test]
    public function should_render_message_when_directory_is_invalid(): void
    {
        self::assertSame(
            '"batman" must be an accessible existing directory',
            self::catch(fn() => v::directory()->assert('batman'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_directory_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"/" must not be an accessible existing directory',
            self::catch(fn() => v::not(v::directory())->assert(dirname('/etc/')))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_directory_is_invalid(): void
    {
        self::assertSame(
            '- "ppz" must be an accessible existing directory',
            self::catch(fn() => v::directory()->assert('ppz'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_directory_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "/" must not be an accessible existing directory',
            self::catch(fn() => v::not(v::directory())->assert(dirname('/etc/')))->getFullMessage(),
        );
    }
}
