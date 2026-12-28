<?php

/*
 * SPDX-License-Identifier: MIT
 * SPDX-FileCopyrightText: (c) Respect Project Contributors
 * SPDX-FileContributor: Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-FileContributor: Henrique Moody <henriquemoody@gmail.com>
 */

declare(strict_types=1);

namespace Respect\Validation\Feature;

use PHPUnit\Framework\Attributes\Test;
use Respect\Validation\Test\TestCase;
use Respect\Validation\ValidatorBuilder as v;

final class GetMessagesTest extends TestCase
{
    #[Test]
    public function should_return_all_validation_messages_in_a_chain(): void
    {
        $validator = v::init()
            ->key('mysql', v::init()
                ->key('host', v::stringType())
                ->key('user', v::stringType())->key('password', v::stringType())
                ->key('schema', v::stringType()))
            ->key('postgresql', v::init()
                ->key('host', v::stringType())
                ->key('user', v::stringType())
                ->key('password', v::stringType())
                ->key('schema', v::stringType()));

        self::assertSame(
            [
                '__root__' => '`["mysql": ["host": 42, "schema": 42], "postgresql": ["user": 42, "password": 42]]` must pass all the rules',
                'mysql' => [
                    '__root__' => '`.mysql` must pass all the rules',
                    'host' => '`.mysql.host` must be a string',
                    'user' => '`.mysql.user` must be present',
                    'password' => '`.mysql.password` must be present',
                    'schema' => '`.mysql.schema` must be a string',
                ],
                'postgresql' => [
                    '__root__' => '`.postgresql` must pass all the rules',
                    'host' => '`.postgresql.host` must be present',
                    'user' => '`.postgresql.user` must be a string',
                    'password' => '`.postgresql.password` must be a string',
                    'schema' => '`.postgresql.schema` must be present',
                ],
            ],
            self::catch(fn() => $validator->assert(['mysql' => ['host' => 42, 'schema' => 42], 'postgresql' => ['user' => 42, 'password' => 42]]))->getMessages(),
        );
    }
}
