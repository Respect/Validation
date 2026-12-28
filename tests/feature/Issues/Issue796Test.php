<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 * SPDX-FileContributor: Jonathan Stewmon <jstewmon@rmn.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature\Issues;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class Issue796Test extends TestCase
{
    #[Test]
    public function should_render_all_messages_when_nested_keys_of_a_named_rule_fail(): void
    {
        $validator = v::named('the given data', v::init()
            ->key(
                'mysql',
                v::init()
                    ->key('host', v::stringType())
                    ->key('user', v::stringType())
                    ->key('password', v::stringType())
                    ->key('schema', v::stringType()),
            )
            ->key(
                'postgresql',
                v::init()
                    ->key('host', v::stringType())
                    ->key('user', v::stringType())
                    ->key('password', v::stringType())
                    ->key('schema', v::stringType()),
            ));

        $input = [
            'mysql' => [
                'host' => 42,
                'user' => 'user',
                'password' => 'password',
                'schema' => 'schema',
            ],
            'postgresql' => [
                'host' => 'host',
                'user' => 42,
                'password' => 'password',
                'schema' => 'schema',
            ],
        ];

        $exception = self::catch(fn() => $validator->assert($input));

        self::assertSame('`.mysql.host` (<- the given data) must be a string', $exception->getMessage());
        self::assertSame(
            <<<'FULL_MESSAGE'
            - the given data must pass all the rules
              - `.mysql.host` must be a string
              - `.postgresql.user` must be a string
            FULL_MESSAGE,
            $exception->getFullMessage(),
        );
        self::assertSame([
            '__root__' => 'the given data must pass all the rules',
            'mysql' => '`.mysql.host` must be a string',
            'postgresql' => '`.postgresql.user` must be a string',
        ], $exception->getMessages());
    }
}
