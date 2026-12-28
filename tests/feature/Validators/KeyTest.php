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

final class KeyTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_the_key_is_missing(): void
    {
        $exception = self::catch(fn() => v::key('foo', v::intType())->assert([]));

        self::assertSame('`.foo` must be present', $exception->getMessage());
        self::assertSame('- `.foo` must be present', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_by_default(): void
    {
        $exception = self::catch(fn() => v::key('foo', v::intType())->assert(['foo' => 'string']));

        self::assertSame('`.foo` must be an integer', $exception->getMessage());
        self::assertSame('- `.foo` must be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::key('foo', v::intType()))->assert(['foo' => 12]));

        self::assertSame('`.foo` must not be an integer', $exception->getMessage());
        self::assertSame('- `.foo` must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_double_inverted_with_missing_key(): void
    {
        $exception = self::catch(fn() => v::not(v::not(v::key('foo', v::intType())))->assert([]));

        self::assertSame('`.foo` must be present', $exception->getMessage());
        self::assertSame('- `.foo` must be present', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapped_name_when_the_key_is_missing(): void
    {
        $exception = self::catch(fn() => v::key('foo', v::named('Wrapped', v::intType()))->assert([]));

        self::assertSame('Wrapped must be present', $exception->getMessage());
        self::assertSame('- Wrapped must be present', $exception->getFullMessage());
        self::assertSame(['foo' => 'Wrapped must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapped_name_by_default(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::key('foo', v::named('Wrapped', v::intType())))->assert(['foo' => 'string']),
        );

        self::assertSame('Wrapped must be an integer', $exception->getMessage());
        self::assertSame('- Wrapped must be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => 'Wrapped must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapped_name_when_inverted(): void
    {
        $exception = self::catch(
            fn() => v::named('Not', v::not(v::named('Wrapper', v::key('foo', v::named('Wrapped', v::intType())))))->assert(['foo' => 12]),
        );

        self::assertSame('Wrapped must not be an integer', $exception->getMessage());
        self::assertSame('- Wrapped must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => 'Wrapped must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name_by_default(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::key('foo', v::intType()))->assert(['foo' => 'string']),
        );

        self::assertSame('`.foo` (<- Wrapper) must be an integer', $exception->getMessage());
        self::assertSame('- `.foo` (<- Wrapper) must be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Wrapper) must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name_when_the_key_is_missing(): void
    {
        $exception = self::catch(fn() => v::named('Wrapper', v::key('foo', v::intType()))->assert([]));

        self::assertSame('`.foo` (<- Wrapper) must be present', $exception->getMessage());
        self::assertSame('- `.foo` (<- Wrapper) must be present', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Wrapper) must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name_when_inverted(): void
    {
        $exception = self::catch(
            fn() => v::named('Not', v::not(v::named('Wrapper', v::key('foo', v::intType()))))->assert(['foo' => 12]),
        );

        self::assertSame('`.foo` (<- Wrapper) must not be an integer', $exception->getMessage());
        self::assertSame('- `.foo` (<- Wrapper) must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Wrapper) must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_not_name_when_inverted(): void
    {
        $exception = self::catch(
            fn() => v::named('Not', v::not(v::key('foo', v::intType())))->assert(['foo' => 12]),
        );

        self::assertSame('`.foo` (<- Not) must not be an integer', $exception->getMessage());
        self::assertSame('- `.foo` (<- Not) must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Not) must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_template_by_default(): void
    {
        $exception = self::catch(
            fn() => v::key('foo', v::intType())->assert(['foo' => 'string'], 'That key is off-key'),
        );

        self::assertSame('That key is off-key', $exception->getMessage());
        self::assertSame('- That key is off-key', $exception->getFullMessage());
        self::assertSame(['foo' => 'That key is off-key'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_template_when_inverted(): void
    {
        $exception = self::catch(
            fn() => v::not(v::key('foo', v::intType()))->assert(['foo' => 12], 'No off-key key'),
        );

        self::assertSame('No off-key key', $exception->getMessage());
        self::assertSame('- No off-key key', $exception->getFullMessage());
        self::assertSame(['foo' => 'No off-key key'], $exception->getMessages());
    }
}
