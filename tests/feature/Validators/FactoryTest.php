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

final class FactoryTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_factory_is_invalid(): void
    {
        $exception = self::catch(fn() => v::factory(fn() => v::intType())->assert(true));

        self::assertSame(
            '`true` must be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            '- `true` must be an integer',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['intType' => '`true` must be an integer'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_factory_is_valid_on_negated_rule(): void
    {
        $exception = self::catch(fn() => v::not(v::factory(fn() => v::intType()))->assert(2));

        self::assertSame(
            '2 must not be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            '- 2 must not be an integer',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notIntType' => '2 must not be an integer'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_factory_is_invalid_with_created_name(): void
    {
        $exception = self::catch(fn() => v::named('Wrapper', v::factory(fn() => v::named('Created', v::intType())))->assert(true));

        self::assertSame(
            'Created must be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Created must be an integer',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['intType' => 'Created must be an integer'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_factory_is_invalid_with_wrapper_name(): void
    {
        $exception = self::catch(fn() => v::named('Wrapper', v::factory(fn() => v::intType()))->assert(true));

        self::assertSame(
            'Wrapper must be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Wrapper must be an integer',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['intType' => 'Wrapper must be an integer'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_factory_is_valid_on_negated_rule_with_created_name(): void
    {
        $exception = self::catch(fn() => v::named('Not', v::not(v::named('Wrapped', v::factory(fn() => v::named('Created', v::intType())))))->assert(2));

        self::assertSame(
            'Created must not be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Created must not be an integer',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notIntType' => 'Created must not be an integer'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_factory_is_valid_on_negated_rule_with_wrapper_name(): void
    {
        $exception = self::catch(fn() => v::named('Not', v::not(v::named('Wrapped', v::factory(fn() => v::intType()))))->assert(2));

        self::assertSame(
            'Wrapped must not be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Wrapped must not be an integer',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notIntType' => 'Wrapped must not be an integer'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_factory_is_valid_on_negated_rule_with_not_name(): void
    {
        $exception = self::catch(fn() => v::named('Not', v::not(v::factory(fn() => v::intType())))->assert(2));

        self::assertSame(
            'Not must not be an integer',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Not must not be an integer',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['notIntType' => 'Not must not be an integer'],
            $exception->getMessages(),
        );
    }

    #[Test]
    public function should_render_all_messages_when_factory_is_invalid_with_template(): void
    {
        $exception = self::catch(fn() => v::factory(fn() => v::intType())->assert(true, 'Factory lizards lounging like lords in the local lagoon'));

        self::assertSame(
            'Factory lizards lounging like lords in the local lagoon',
            $exception->getMessage(),
        );
        self::assertSame(
            '- Factory lizards lounging like lords in the local lagoon',
            $exception->getFullMessage(),
        );
        self::assertSame(
            ['intType' => 'Factory lizards lounging like lords in the local lagoon'],
            $exception->getMessages(),
        );
    }
}
