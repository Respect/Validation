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

final class GetMessagesWithReplacementsTest extends TestCase
{
    #[Test]
    public function should_return_all_validation_messages_with_replacements(): void
    {
        $validator = v::init()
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
            );

        $exception = self::catch(function () use ($validator): void {
            $validator->assert(
                [
                    'mysql' => [
                        'host' => 42,
                        'schema' => 42,
                    ],
                    'postgresql' => [
                        'user' => 42,
                        'password' => 42,
                    ],
                ],
                [
                    'mysql' => [
                        'user' => 'Value should be a MySQL username',
                        'host' => '`{{subject}}` should be a MySQL host',
                    ],
                    'postgresql' => ['schema' => 'You must provide a valid PostgreSQL schema'],
                ],
            );
        });

        self::assertSame(
            [
                '__root__' => '`["mysql": ["host": 42, "schema": 42], "postgresql": ["user": 42, "password": 42]]` must pass all the rules',
                'mysql' => [
                    '__root__' => '`.mysql` must pass all the rules',
                    'host' => '``.mysql.host`` should be a MySQL host',
                    'user' => 'Value should be a MySQL username',
                    'password' => '`.mysql.password` must be present',
                    'schema' => '`.mysql.schema` must be a string',
                ],
                'postgresql' => [
                    '__root__' => '`.postgresql` must pass all the rules',
                    'host' => '`.postgresql.host` must be present',
                    'user' => '`.postgresql.user` must be a string',
                    'password' => '`.postgresql.password` must be a string',
                    'schema' => 'You must provide a valid PostgreSQL schema',
                ],
            ],
            $exception->getMessages(),
        );
    }
}
