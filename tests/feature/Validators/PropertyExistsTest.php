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

final class PropertyExistsTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_property_does_not_exist(): void
    {
        $exception = self::catch(fn() => v::propertyExists('foo')->assert((object) ['bar' => 'baz']));

        self::assertSame('`.foo` must be present', $exception->getMessage());
        self::assertSame('- `.foo` must be present', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_property_exists_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::propertyExists('foo'))->assert((object) ['foo' => 'baz']));

        self::assertSame('`.foo` must not be present', $exception->getMessage());
        self::assertSame('- `.foo` must not be present', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` must not be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_property_has_custom_name(): void
    {
        $exception = self::catch(
            fn() => v::named('Custom name', v::propertyExists('foo'))->assert((object) ['bar' => 'baz']),
        );

        self::assertSame('`.foo` (<- Custom name) must be present', $exception->getMessage());
        self::assertSame('- `.foo` (<- Custom name) must be present', $exception->getFullMessage());
        self::assertSame(['foo' => '`.foo` (<- Custom name) must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_property_has_custom_template(): void
    {
        $exception = self::catch(
            fn() => v::propertyExists('foo')->assert((object) ['bar' => 'baz'], 'Custom template for {{subject}}'),
        );

        self::assertSame('Custom template for `.foo`', $exception->getMessage());
        self::assertSame('- Custom template for `.foo`', $exception->getFullMessage());
        self::assertSame(['foo' => 'Custom template for `.foo`'], $exception->getMessages());
    }
}
