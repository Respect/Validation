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

final class GraphTest extends TestCase
{
    #[Test]
    public function should_render_message_when_graph_is_invalid(): void
    {
        self::assertSame(
            '"foo\\nbar" must consist only of printable non-spacing characters',
            self::catch(fn() => v::graph()->assert("foo\nbar"))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_graph_is_invalid_with_additional_characters(): void
    {
        self::assertSame(
            '"foo\\nbar" must consist only of printable non-spacing characters or "foo"',
            self::catch(fn() => v::graph('foo')->assert("foo\nbar"))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_graph_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '"foobar" must not consist only of printable non-spacing characters',
            self::catch(fn() => v::not(v::graph())->assert('foobar'))->getMessage(),
        );
    }

    #[Test]
    public function should_render_message_when_graph_is_valid_on_negated_rule_with_additional_characters(): void
    {
        self::assertSame(
            '"foo\\nbar" must not consist only of printable non-spacing characters or "\\n"',
            self::catch(fn() => v::not(v::graph("\n"))->assert("foo\nbar"))->getMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_graph_is_invalid(): void
    {
        self::assertSame(
            '- "foo\\nbar" must consist only of printable non-spacing characters',
            self::catch(fn() => v::graph()->assert("foo\nbar"))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_graph_is_invalid_with_additional_characters(): void
    {
        self::assertSame(
            '- "foo\\nbar" must consist only of printable non-spacing characters or "foo"',
            self::catch(fn() => v::graph('foo')->assert("foo\nbar"))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_graph_is_valid_on_negated_rule(): void
    {
        self::assertSame(
            '- "foobar" must not consist only of printable non-spacing characters',
            self::catch(fn() => v::not(v::graph())->assert('foobar'))->getFullMessage(),
        );
    }

    #[Test]
    public function should_render_full_message_when_graph_is_valid_on_negated_rule_with_additional_characters(): void
    {
        self::assertSame(
            '- "foo\\nbar" must not consist only of printable non-spacing characters or "\\n"',
            self::catch(fn() => v::not(v::graph("\n"))->assert("foo\nbar"))->getFullMessage(),
        );
    }
}
