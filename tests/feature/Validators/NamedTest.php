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

final class NamedTest extends TestCase
{
    #[Test]
    public function should_render_all_messages_by_default(): void
    {
        $exception = self::catch(fn() => v::named('Potato', v::stringType())->assert(12));

        self::assertSame('Potato must be a string', $exception->getMessage());
        self::assertSame('- Potato must be a string', $exception->getFullMessage());
        self::assertSame(['stringType' => 'Potato must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_inverted(): void
    {
        $exception = self::catch(fn() => v::not(v::named('Zucchini', v::intType()))->assert(12));

        self::assertSame('Zucchini must not be an integer', $exception->getMessage());
        self::assertSame('- Zucchini must not be an integer', $exception->getFullMessage());
        self::assertSame(['notIntType' => 'Zucchini must not be an integer'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_named_is_used_within_another_named(): void
    {
        $exception = self::catch(fn() => v::named('Mushroom', v::named('Eggplant', v::stringType()))->assert(12));

        self::assertSame('Eggplant must be a string', $exception->getMessage());
        self::assertSame('- Eggplant must be a string', $exception->getFullMessage());
        self::assertSame(['stringType' => 'Eggplant must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_bound(): void
    {
        $exception = self::catch(fn() => v::named('Pumpkin', v::attributes())->assert(null));

        self::assertSame('Pumpkin must be an object', $exception->getMessage());
        self::assertSame('- Pumpkin must be an object', $exception->getFullMessage());
        self::assertSame(['attributes' => 'Pumpkin must be an object'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_key_does_not_exist(): void
    {
        $exception = self::catch(fn() => v::key('vegetable', v::named('Paprika', v::stringType()))->assert([]));

        self::assertSame('Paprika must be present', $exception->getMessage());
        self::assertSame('- Paprika must be present', $exception->getFullMessage());
        self::assertSame(['vegetable' => 'Paprika must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_property_does_not_exist(): void
    {
        $exception = self::catch(fn() => v::key('vegetable', v::named('Broccoli', v::stringType()))->assert((object) []));

        self::assertSame('Broccoli must be present', $exception->getMessage());
        self::assertSame('- Broccoli must be present', $exception->getFullMessage());
        self::assertSame(['vegetable' => 'Broccoli must be present'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_the_key_fails_validation(): void
    {
        $exception = self::catch(fn() => v::key('vegetable', v::named('Artichoke', v::stringType()))->assert(['vegetable' => 12]));

        self::assertSame('Artichoke must be a string', $exception->getMessage());
        self::assertSame('- Artichoke must be a string', $exception->getFullMessage());
        self::assertSame(['vegetable' => 'Artichoke must be a string'], $exception->getMessages());
    }

    #[Test]
    public function should_render_all_messages_when_a_nested_key_fails_validation(): void
    {
        $validator = v::key(
            'vegetables',
            v::named(
                'Vegetables',
                v::init()
                    ->key('root', v::stringType())
                    ->key('stems', v::stringType())
                    ->keyExists('fruits'),
            ),
        );

        $exception = self::catch(fn() => $validator->assert(['vegetables' => ['root' => 12, 'stems' => 12]]));

        self::assertSame('`.vegetables.root` (<- Vegetables) must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Vegetables must pass all the rules
              - `.vegetables.root` must be a string
              - `.vegetables.stems` must be a string
              - `.vegetables.fruits` must be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame(
            [
                '__root__' => 'Vegetables must pass all the rules',
                'root' => '`.vegetables.root` must be a string',
                'stems' => '`.vegetables.stems` must be a string',
                'fruits' => '`.vegetables.fruits` must be present',
            ],
            $exception->getMessages(),
        );
    }
}
