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

final class SymbolicLinkTest extends TestCase
{
    #[Test]
    public function should_render_message_when_symbolic_link_is_invalid(): void
    {
        self::assertSame(
            '"tests/fixtures/fake-filename" must be an accessible existing symbolic link',
            self::catch(fn() => v::symbolicLink()->assert('tests/fixtures/fake-filename'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_symbolic_link_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"tests/fixtures/symbolic-link" must not be an accessible existing symbolic link',
            self::catch(fn() => v::not(v::symbolicLink())->assert('tests/fixtures/symbolic-link'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_symbolic_link_is_invalid(): void
    {
        self::assertSame(
            '- "tests/fixtures/fake-filename" must be an accessible existing symbolic link',
            self::catch(fn() => v::symbolicLink()->assert('tests/fixtures/fake-filename'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_symbolic_link_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "tests/fixtures/symbolic-link" must not be an accessible existing symbolic link',
            self::catch(fn() => v::not(v::symbolicLink())->assert('tests/fixtures/symbolic-link'))->getFullMessage(),
        );
    }
}
