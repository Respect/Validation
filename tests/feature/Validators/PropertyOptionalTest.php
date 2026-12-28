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

final class PropertyOptionalTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_property_is_not_an_integer(): void
    {
        $exception = self::catch(fn() => v::propertyOptional('foo', v::intType())->assert((object) ['foo' => 'string']));

        self::assertSame('`.foo` must be an integer', $exception->getMessage());
        self::assertSame('- `.foo` must be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_property_is_an_integer_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::propertyOptional('foo', v::intType()))->assert((object) ['foo' => 12]));

        self::assertSame('`.foo` must not be an integer', $exception->getMessage());
        self::assertSame('- `.foo` must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_property_is_missing_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::propertyOptional('foo', v::intType()))->assert(new stdClass()));

        self::assertSame('`.foo` must be present', $exception->getMessage());
        self::assertSame('- `.foo` must be present', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapped_name(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::propertyOptional('foo', v::named('Wrapped', v::intType())))->assert((object) ['foo' => 'string']),
        );

        self::assertSame('Wrapped must be an integer', $exception->getMessage());
        self::assertSame('- Wrapped must be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => 'Wrapped must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapped_name_on_negated_rule(): void
    {
        $exception = self::catch(
            fn() => v::named('Not', v::not(v::named('Wrapper', v::propertyOptional('foo', v::named('Wrapped', v::intType())))))->assert((object) ['foo' => 12]),
        );

        self::assertSame('Wrapped must not be an integer', $exception->getMessage());
        self::assertSame('- Wrapped must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => 'Wrapped must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name(): void
    {
        $exception = self::catch(
            fn() => v::named('Wrapper', v::propertyOptional('foo', v::intType()))->assert((object) ['foo' => 'string']),
        );

        self::assertSame('`.foo` (<- Wrapper) must be an integer', $exception->getMessage());
        self::assertSame('- `.foo` (<- Wrapper) must be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Wrapper) must be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_wrapper_name_on_negated_rule(): void
    {
        $exception = self::catch(
            fn() => v::named('Not', v::not(v::named('Wrapper', v::propertyOptional('foo', v::intType()))))->assert((object) ['foo' => 12]),
        );

        self::assertSame('`.foo` (<- Wrapper) must not be an integer', $exception->getMessage());
        self::assertSame('- `.foo` (<- Wrapper) must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Wrapper) must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_not_name_on_negated_rule(): void
    {
        $exception = self::catch(
            fn() => v::named('Not', v::not(v::propertyOptional('foo', v::intType())))->assert((object) ['foo' => 12]),
        );

        self::assertSame('`.foo` (<- Not) must not be an integer', $exception->getMessage());
        self::assertSame('- `.foo` (<- Not) must not be an integer', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Not) must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_custom_template(): void
    {
        $exception = self::catch(
            fn() => v::propertyOptional('foo', v::intType())->assert((object) ['foo' => 'string'], 'Proper property planners plan precise property plots'),
        );

        self::assertSame('Proper property planners plan precise property plots', $exception->getMessage());
        self::assertSame('- Proper property planners plan precise property plots', $exception->getFullMessage());
        self::assertSame(['foo' => 'Proper property planners plan precise property plots'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_with_custom_template_on_negated_rule(): void
    {
        $exception = self::catch(
            fn() => v::not(v::propertyOptional('foo', v::intType()))->assert((object) ['foo' => 12], 'Not proving prudent property planning promotes prosperity'),
        );

        self::assertSame('Not proving prudent property planning promotes prosperity', $exception->getMessage());
        self::assertSame('- Not proving prudent property planning promotes prosperity', $exception->getFullMessage());
        self::assertSame(['foo' => 'Not proving prudent property planning promotes prosperity'], $exception->getMessages());
    }
}
