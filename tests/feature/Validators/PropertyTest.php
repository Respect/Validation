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

final class PropertyTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_property_is_missing(): void
    {
        $exception = self::catch(fn() => v::property('foo', v::intType())->assert(new stdClass()));

        self::assertSame('`.foo` must be present', $exception->getMessage());
        self::assertSame('- `.foo` must be present', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_property_is_not_an_integer(): void
    {
        $exception = self::catch(fn() => v::property('foo', v::intType())->assert((object) ['foo' => 'string']));

        self::assertSame('`.foo` must be an integer', $exception->getMessage());
        self::assertSame('- `.foo` must be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_property_is_an_integer_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::property('foo', v::intType()))->assert((object) ['foo' => 12]));

        self::assertSame('`.foo` must not be an integer', $exception->getMessage());
        self::assertSame('- `.foo` must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_property_is_missing_on_double_inverted_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::not(v::property('foo', v::intType())))->assert(new stdClass()));

        self::assertSame('`.foo` must be present', $exception->getMessage());
        self::assertSame('- `.foo` must be present', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapped_name_when_property_is_missing(): void
    {
        $exception = self::catch(fn() => v::property('foo', v::named('Wrapped', v::intType()))->assert(new stdClass()));

        self::assertSame('Wrapped must be present', $exception->getMessage());
        self::assertSame('- Wrapped must be present', $exception->getFullMessage());
        self::assertSame(['foo' => 'Wrapped must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapped_name(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::property('foo', v::named('Wrapped', v::intType())))->assert((object) ['foo' => 'string']),
        );

        self::assertSame('Wrapped must be an integer', $exception->getMessage());
        self::assertSame('- Wrapped must be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => 'Wrapped must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapped_name_on_negated_rule(): void
    {
        $exception = self::catch(
            fn() => v::named('Not', v::not(v::named('Wrapper', v::property('foo', v::named('Wrapped', v::intType())))))->assert((object) ['foo' => 12]),
        );

        self::assertSame('Wrapped must not be an integer', $exception->getMessage());
        self::assertSame('- Wrapped must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => 'Wrapped must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::property('foo', v::intType()))->assert((object) ['foo' => 'string']),
        );

        self::assertSame('`.foo` (<- Wrapper) must be an integer', $exception->getMessage());
        self::assertSame('- `.foo` (<- Wrapper) must be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Wrapper) must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name_when_property_is_missing(): void
    {
        $exception = self::catch(fn() => v::named('Wrapper', v::property('foo', v::intType()))->assert(new stdClass()));

        self::assertSame('`.foo` (<- Wrapper) must be present', $exception->getMessage());
        self::assertSame('- `.foo` (<- Wrapper) must be present', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Wrapper) must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name_on_negated_rule(): void
    {
        $exception = self::catch(
            fn() => v::named('Not', v::not(v::named('Wrapper', v::property('foo', v::intType()))))->assert((object) ['foo' => 12]),
        );

        self::assertSame('`.foo` (<- Wrapper) must not be an integer', $exception->getMessage());
        self::assertSame('- `.foo` (<- Wrapper) must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Wrapper) must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_not_name_on_negated_rule(): void
    {
        $exception = self::catch(
            fn() => v::named('Not', v::not(v::property('foo', v::intType())))->assert((object) ['foo' => 12]),
        );

        self::assertSame('`.foo` (<- Not) must not be an integer', $exception->getMessage());
        self::assertSame('- `.foo` (<- Not) must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Not) must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_custom_template(): void
    {
        $exception = self::catch(
            fn() => v::property('foo', v::intType())->assert((object) ['foo' => 'string'], 'Particularly precautions perplexing property'),
        );

        self::assertSame('Particularly precautions perplexing property', $exception->getMessage());
        self::assertSame('- Particularly precautions perplexing property', $exception->getFullMessage());
        self::assertSame(['foo' => 'Particularly precautions perplexing property'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_custom_template_on_negated_rule(): void
    {
        $exception = self::catch(
            fn() => v::not(v::property('foo', v::intType()))->assert((object) ['foo' => 12], 'Not a prompt prospect of a particularly primitive property'),
        );

        self::assertSame('Not a prompt prospect of a particularly primitive property', $exception->getMessage());
        self::assertSame('- Not a prompt prospect of a particularly primitive property', $exception->getFullMessage());
        self::assertSame(
            ['foo' => 'Not a prompt prospect of a particularly primitive property'],
            $exception->getMessages(),
        );
    }
}
