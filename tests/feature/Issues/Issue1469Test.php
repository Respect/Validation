<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Issues;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class Issue1469Test extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_key_set_fails(): void
    {
        $validator = v::init()
            ->arrayVal()
            ->keySet(
                v::key(
                    'order_items',
                    v::init()
                        ->arrayVal()
                        ->each(
                            v::keySet(
                                v::key('product_title', v::stringVal()->notBlank()),
                                v::key('quantity', v::intVal()->notBlank()),
                            ),
                        )
                        ->notBlank(),
                ),
            );

        $input = [
            'order_items' => [
                [
                    'product_title' => 'test',
                    'quantity' => 'test',
                ],
                ['product_title2' => 'test'],
            ],
        ];

        $exception = self::catch(fn() => $validator->assert($input));

        self::assertSame('`.order_items.0.quantity` must be an integer', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - Each item in `.order_items` must be valid
              - `.order_items.0` validation failed
                - `.order_items.0.quantity` must be an integer
              - `.order_items.1` contains both missing and extra keys
                - `.order_items.1.product_title` must be present
                - `.order_items.1.quantity` must be present
                - `.order_items.1.product_title2` must not be present
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame([
            'keySet' => [
                '__root__' => 'Each item in `.order_items` must be valid',
                0 => '`.order_items.0.quantity` must be an integer',
                1 => [
                    '__root__' => '`.order_items.1` contains both missing and extra keys',
                    'product_title' => '`.order_items.1.product_title` must be present',
                    'quantity' => '`.order_items.1.quantity` must be present',
                    'product_title2' => '`.order_items.1.product_title2` must not be present',
                ],
            ],
        ], $exception->getMessages());
    }
}
